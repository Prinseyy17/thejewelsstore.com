// TJS metal tint: recolour the metal in a product photo to white, yellow or rose gold, with karat changing the depth.
// tjsTintPrep(img) -> prep (does the slow analysis once); tjsTint(prep, metal, karat) -> canvas.
// Metal is found as smooth (low-texture), not-background, not-too-colourful pixels; diamonds are left alone because their
// facets make the texture busy; coloured stones are left alone because they are saturated; bright highlights stay white.
(function () {
  const CREAM = [247, 239, 227];
  const sm = (a, b, x) => { const t = Math.min(1, Math.max(0, (x - a) / (b - a))); return t * t * (3 - 2 * t); };
  // target metal colours (linear-ish multipliers on luminance) at 18K; karat scales how far from white the tint goes
  const BASE = { white: [0.97, 0.98, 1.0], yellow: [1.0, 0.80, 0.42], rose: [1.0, 0.70, 0.58] };
  const KAR = { 9: 0.55, 14: 0.78, 18: 1, 21: 1.18, 22: 1.28 };
  window.tjsTintPrep = function (img) {
    const W = img.naturalWidth || img.width, H = img.naturalHeight || img.height;
    const cv = new OffscreenCanvas(W, H), cx = cv.getContext('2d'); cx.drawImage(img, 0, 0);
    const id = cx.getImageData(0, 0, W, H), d = id.data, N = W * H;
    const L = new Float32Array(N), S = new Float32Array(N);
    for (let i = 0; i < N; i++) {
      const r = d[i * 4], g = d[i * 4 + 1], b = d[i * 4 + 2];
      L[i] = (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255;
      const mx = Math.max(r, g, b), mn = Math.min(r, g, b); S[i] = mx ? (mx - mn) / mx : 0;
    }
    // local texture: mean absolute difference from a 2px-radius neighbourhood, then box-blurred
    const T = new Float32Array(N);
    for (let y = 2; y < H - 2; y++) for (let x = 2; x < W - 2; x++) {
      const i = y * W + x; let s = 0;
      s += Math.abs(L[i] - L[i - 2]) + Math.abs(L[i] - L[i + 2]) + Math.abs(L[i] - L[i - 2 * W]) + Math.abs(L[i] - L[i + 2 * W]);
      T[i] = s / 4;
    }
    const blur = (A, r) => { const B = new Float32Array(N), C = new Float32Array(N);
      for (let y = 0; y < H; y++) { let acc = 0; for (let x = -r; x < W; x++) { if (x + r < W) acc += A[y * W + x + r]; if (x - r - 1 >= 0) acc -= A[y * W + x - r - 1]; if (x >= 0) B[y * W + x] = acc / (2 * r + 1); } }
      for (let x = 0; x < W; x++) { let acc = 0; for (let y = -r; y < H; y++) { if (y + r < H) acc += B[(y + r) * W + x]; if (y - r - 1 >= 0) acc -= B[(y - r - 1) * W + x]; if (y >= 0) C[y * W + x] = acc / (2 * r + 1); } }
      return C; };
    const Tb = blur(T, Math.max(3, Math.round(W / 160)));
    // weight: how sure we are a pixel is metal
    const M = new Float32Array(N);
    for (let i = 0; i < N; i++) {
      const r = d[i * 4], g = d[i * 4 + 1], b = d[i * 4 + 2];
      const bg = Math.hypot(r - CREAM[0], g - CREAM[1], b - CREAM[2]);
      const notBg = sm(10, 30, bg);
      // shadow on the cream: same colour balance as the cream, only darker, and very soft
      const sum = r + g + b + 1, cr = Math.hypot(r / sum - 0.3458, g / sum - 0.3346, b / sum - 0.3178);
      const shadow = (1 - sm(0.006, 0.016, cr)) * (1 - sm(0.006, 0.02, Tb[i]));
      const smooth = 1 - sm(0.035, 0.075, Tb[i]);
      // gold can be fairly saturated (yellow up to ~0.55), coloured stones are more saturated or not warm
      const hueWarm = (r >= g && g >= b) ? 1 : (r >= b && g >= b ? 0.8 : 0.25);
      const notStone = 1 - sm(0.5, 0.7, S[i]);
      // coloured metal between small diamonds: busy texture, but clearly warm and tinted
      const warmMetal = sm(0.12, 0.22, S[i]) * hueWarm;
      M[i] = notBg * (1 - shadow) * notStone * Math.max(smooth * hueWarm, warmMetal);
    }
    const Mb = blur(M, 2);
    return { W, H, d: new Uint8ClampedArray(d), L, M: Mb };
  };
  window.tjsTint = function (prep, metal, karat) {
    const { W, H, d, L, M } = prep, N = W * H, k = KAR[karat] || 1, base = BASE[metal] || BASE.white;
    const tgt = base.map(c => 1 - (1 - c) * (metal === 'white' ? 1 : k));
    const out = new ImageData(W, H), o = out.data;
    for (let i = 0; i < N; i++) {
      const w = M[i] * (1 - sm(0.9, 0.99, L[i]));
      const l = L[i];
      // tone curve keeps metal shading: dark stays dark, mid gets the colour, top keeps a lighter tint
      for (let c = 0; c < 3; c++) {
        const tinted = 255 * Math.min(1, l * (tgt[c] + (1 - tgt[c]) * sm(0.6, 0.98, l) * 0.6) * 1.06);
        o[i * 4 + c] = d[i * 4 + c] * (1 - w) + tinted * w;
      }
      o[i * 4 + 3] = 255;
    }
    const cv = new OffscreenCanvas(W, H); cv.getContext('2d').putImageData(out, 0, 0); return cv;
  };
  window.tjsTintMask = function (prep) { const { W, H, M } = prep, out = new ImageData(W, H); for (let i = 0; i < W * H; i++) { const v = 255 * M[i]; out.data.set([v, v, v, 255], i * 4); } const cv = new OffscreenCanvas(W, H); cv.getContext('2d').putImageData(out, 0, 0); return cv; };
})();
