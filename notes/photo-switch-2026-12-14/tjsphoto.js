// TJS product photo: background to cream, piece centred on a square with even padding. Runs in a browser (canvas).
// tjsPhoto(blob, opts) -> {canvas, info}. Pure pixel maths, no outside services.
window.tjsPhoto = async function (blob, o = {}) {
  const CREAM = o.cream || [247, 239, 227], OUT = o.size || 1200, FILL = o.fill || 0.72;
  const bm = await createImageBitmap(blob);
  // work at up to 1600 px on the long side
  const k = Math.min(1, 1600 / Math.max(bm.width, bm.height)), W = Math.round(bm.width * k), H = Math.round(bm.height * k);
  const cv = new OffscreenCanvas(W, H), cx = cv.getContext('2d', { willReadFrequently: true }); cx.drawImage(bm, 0, 0, W, H);
  const img = cx.getImageData(0, 0, W, H), d = img.data;
  // 1. background model: grid cells, median colour, keep calm cells near the border colour, fit a quadratic surface per channel
  const G = 32, cw = W / G, ch = H / G, cells = [];
  for (let gy = 0; gy < G; gy++) for (let gx = 0; gx < G; gx++) {
    const x0 = Math.floor(gx * cw), y0 = Math.floor(gy * ch), x1 = Math.floor((gx + 1) * cw), y1 = Math.floor((gy + 1) * ch), v = [[], [], []];
    for (let y = y0; y < y1; y += 2) for (let x = x0; x < x1; x += 2) { const p = (y * W + x) * 4; v[0].push(d[p]); v[1].push(d[p + 1]); v[2].push(d[p + 2]); }
    const med = v.map(a => a.sort((p, q) => p - q)[a.length >> 1]);
    const L = v[0].map((_, i) => v[0][i] + v[1][i] + v[2][i]).sort((p, q) => p - q);
    cells.push({ x: (gx + .5) / G, y: (gy + .5) / G, med, spread: (L[Math.floor(L.length * .9)] - L[Math.floor(L.length * .1)]) / 3, edge: gx === 0 || gy === 0 || gx === G - 1 || gy === G - 1 });
  }
  const edge = cells.filter(c => c.edge), bg0 = [0, 1, 2].map(i => edge.map(c => c.med[i]).sort((p, q) => p - q)[edge.length >> 1]);
  let use = cells.filter(c => c.spread < 14 && Math.max(...c.med.map((m, i) => Math.abs(m - bg0[i]))) < 60);
  const basis = c => [1, c.x, c.y, c.x * c.x, c.y * c.y, c.x * c.y];
  const fit = (pts, i) => { // least squares, 6x6 normal equations
    const A = Array.from({ length: 6 }, () => new Array(7).fill(0));
    for (const c of pts) { const b = basis(c); for (let r = 0; r < 6; r++) { for (let s = 0; s < 6; s++) A[r][s] += b[r] * b[s]; A[r][6] += b[r] * c.med[i]; } }
    for (let r = 0; r < 6; r++) A[r][r] += 1e-6;
    for (let r = 0; r < 6; r++) { let m = r; for (let q = r + 1; q < 6; q++) if (Math.abs(A[q][r]) > Math.abs(A[m][r])) m = q; [A[r], A[m]] = [A[m], A[r]]; for (let q = 0; q < 6; q++) if (q !== r) { const f = A[q][r] / A[r][r]; for (let s = r; s < 7; s++) A[q][s] -= f * A[r][s]; } }
    return A.map((row, r) => row[6] / row[r]);
  };
  let coef;
  for (let it = 0; it < 3; it++) {
    coef = [0, 1, 2].map(i => fit(use, i));
    const res = use.map(c => Math.max(...[0, 1, 2].map(i => Math.abs(basis(c).reduce((s, b, j) => s + b * coef[i][j], 0) - c.med[i]))));
    const lim = Math.max(6, res.slice().sort((p, q) => p - q)[Math.floor(res.length * .85)]);
    use = use.filter((c, j) => res[j] <= lim);
  }
  const quad = (u, v, i) => { const c = coef[i]; return c[0] + c[1] * u + c[2] * v + c[3] * u * u + c[4] * v * v + c[5] * u * v; };
  // local model: calm cells close to the smooth fit are background; the rest are filled in from their neighbours
  const isBg = new Uint8Array(G * G), val = [0, 1, 2].map(() => new Float32Array(G * G));
  cells.forEach((c, j) => { const r = Math.max(...[0, 1, 2].map(i => Math.abs(quad(c.x, c.y, i) - c.med[i]))); const ok = c.spread < 14 && r < 45; isBg[j] = ok ? 1 : 0; for (let i = 0; i < 3; i++) val[i][j] = ok ? c.med[i] : quad(c.x, c.y, i); });
  for (let it = 0; it < 300; it++) for (let j = 0; j < G * G; j++) if (!isBg[j]) { const x = j % G, y = (j / G) | 0; for (let i = 0; i < 3; i++) { let t = 0, n = 0; if (x > 0) { t += val[i][j - 1]; n++; } if (x < G - 1) { t += val[i][j + 1]; n++; } if (y > 0) { t += val[i][j - G]; n++; } if (y < G - 1) { t += val[i][j + G]; n++; } val[i][j] = t / n; } }
  const bgAt = (x, y, i) => { const gx = Math.min(G - 1.001, Math.max(0, x / cw - .5)), gy = Math.min(G - 1.001, Math.max(0, y / ch - .5)), x0 = gx | 0, y0 = gy | 0, fx = gx - x0, fy = gy - y0, a = val[i], j = y0 * G + x0;
    return a[j] * (1 - fx) * (1 - fy) + a[j + 1] * fx * (1 - fy) + a[j + G] * (1 - fx) * fy + a[j + G + 1] * fx * fy; };
  // 2. per pixel: difference from background, local contrast guard, background-connected region
  const dif = new Float32Array(W * H), bgc = new Float32Array(W * H * 3);
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    const p = y * W + x; let m = 0;
    for (let i = 0; i < 3; i++) { const b = bgAt(x, y, i); bgc[p * 3 + i] = b; m = Math.max(m, Math.abs(d[p * 4 + i] - b)); }
    dif[p] = m;
  }
  // flood fill (downsampled 4x) of "near background" from the border = open background
  const s = 4, w4 = Math.ceil(W / s), h4 = Math.ceil(H / s), near = new Uint8Array(w4 * h4), open = new Uint8Array(w4 * h4);
  for (let y = 0; y < h4; y++) for (let x = 0; x < w4; x++) { let m = 0; for (let yy = y * s; yy < Math.min(H, y * s + s); yy++) for (let xx = x * s; xx < Math.min(W, x * s + s); xx++) m = Math.max(m, dif[yy * W + xx]); near[y * w4 + x] = m < 44 ? 1 : 0; }
  const st = []; for (let x = 0; x < w4; x++) { st.push(x, (h4 - 1) * w4 + x); } for (let y = 0; y < h4; y++) { st.push(y * w4, y * w4 + w4 - 1); }
  while (st.length) { const q = st.pop(); if (open[q] || !near[q]) continue; open[q] = 1; const x = q % w4, y = (q / w4) | 0; if (x > 0) st.push(q - 1); if (x < w4 - 1) st.push(q + 1); if (y > 0) st.push(q - w4); if (y < h4 - 1) st.push(q + w4); }
  // enclosed background (inside a ring, between earrings): large near-background areas count as open too; small ones (stone facets) do not
  const seen = new Uint8Array(w4 * h4), minArea = w4 * h4 * 0.004;
  for (let q0 = 0; q0 < w4 * h4; q0++) {
    if (seen[q0] || open[q0] || !near[q0]) continue;
    const comp = [], st2 = [q0]; seen[q0] = 1;
    while (st2.length) { const q = st2.pop(); comp.push(q); const x = q % w4, y = (q / w4) | 0; for (const n of [x > 0 ? q - 1 : -1, x < w4 - 1 ? q + 1 : -1, y > 0 ? q - w4 : -1, y < h4 - 1 ? q + w4 : -1]) if (n >= 0 && !seen[n] && !open[n] && near[n]) { seen[n] = 1; st2.push(n); } }
    if (comp.length >= minArea) comp.forEach(q => open[q] = 1);
  }
  // blur the open map a little so the edge is soft
  const openS = new Float32Array(w4 * h4);
  for (let y = 0; y < h4; y++) for (let x = 0; x < w4; x++) { let t = 0, n = 0; for (let dy = -1; dy <= 1; dy++) for (let dx = -1; dx <= 1; dx++) { const X = x + dx, Y = y + dy; if (X >= 0 && Y >= 0 && X < w4 && Y < h4) { t += open[Y * w4 + X]; n++; } } openS[y * w4 + x] = t / n; }
  const sm = (a, b, v) => { const t = Math.min(1, Math.max(0, (v - a) / (b - a))); return t * t * (3 - 2 * t); };
  // gentle exposure lift for the piece: bring the background's brightness toward the cream, at most 18 %
  const bgL = (bg0[0] + bg0[1] + bg0[2]) / 3, crL = (CREAM[0] + CREAM[1] + CREAM[2]) / 3, gain = Math.min(1.18, Math.max(1, crL / bgL));
  const alpha = new Float32Array(W * H); // 1 = background (cream), 0 = piece
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    const p = y * W + x, op = openS[Math.min(h4 - 1, (y / s) | 0) * w4 + Math.min(w4 - 1, (x / s) | 0)];
    const aOpen = 1 - sm(14, 50, dif[p]), aHole = 1 - sm(3, 10, dif[p]);
    alpha[p] = op * aOpen + (1 - op) * aHole;
  }
  for (let p = 0; p < W * H; p++) {
    const a = alpha[p];
    for (let i = 0; i < 3; i++) {
      // keep the shadow: background pixels keep their darkness relative to the background, mapped onto cream
      const v = d[p * 4 + i], b = bgc[p * 3 + i], shade = Math.min(1, v / Math.max(1, b));
      const bgOut = CREAM[i] * (0.55 + 0.45 * shade);
      const fg = Math.min(255, v * gain);
      d[p * 4 + i] = Math.round(fg * (1 - a) + bgOut * a);
    }
  }
  cx.putImageData(img, 0, 0);
  // 3. bounding box of the piece (alpha < .4 on the 4x grid, ignoring specks)
  const solid = new Uint8Array(w4 * h4);
  for (let y = 0; y < h4; y++) for (let x = 0; x < w4; x++) { let c = 0, n = 0; for (let yy = y * s; yy < Math.min(H, y * s + s); yy++) for (let xx = x * s; xx < Math.min(W, x * s + s); xx++) { n++; if (alpha[yy * W + xx] < .4) c++; } solid[y * w4 + x] = c > n * .3 ? 1 : 0; }
  // pieces = connected solid areas (8-neighbour, bridging 2-cell gaps); keep ones at least 4 % of the biggest; smaller specks are dust
  const lab = new Int32Array(w4 * h4).fill(-1), comps = [];
  for (let q0 = 0; q0 < w4 * h4; q0++) {
    if (!solid[q0] || lab[q0] >= 0) continue;
    const id = comps.length, list = [], st3 = [q0]; lab[q0] = id;
    while (st3.length) { const q = st3.pop(); list.push(q); const x = q % w4, y = (q / w4) | 0; for (let dy = -2; dy <= 2; dy++) for (let dx = -2; dx <= 2; dx++) { const X = x + dx, Y = y + dy; if (X < 0 || Y < 0 || X >= w4 || Y >= h4) continue; const n = Y * w4 + X; if (solid[n] && lab[n] < 0) { lab[n] = id; st3.push(n); } } }
    comps.push(list);
  }
  const big = comps.reduce((m, c) => Math.max(m, c.length), 0), keep = new Uint8Array(comps.length);
  comps.forEach((c, i) => { if (c.length >= big * .04) keep[i] = 1; });
  // paint dust specks out with the background
  let dusted = 0;
  // a speck counts as dust only if it is well clear of the piece (more than 4 % of the image away); anything on or near the piece is left untouched
  const R = Math.max(3, Math.round(Math.max(w4, h4) * .04)), nearPiece = new Uint8Array(w4 * h4);
  comps.forEach((c, i) => { if (keep[i]) c.forEach(q => { const x = q % w4, y = (q / w4) | 0; for (let dy = -R; dy <= R; dy++) for (let dx = -R; dx <= R; dx++) { const X = x + dx, Y = y + dy; if (X >= 0 && Y >= 0 && X < w4 && Y < h4) nearPiece[Y * w4 + X] = 1; } }); });
  // each speck: take its box (plus a margin) and fill it by blending the colours along the box's edges, so it matches the shading around it
  comps.forEach((c, i) => {
    if (keep[i] || c.some(q => nearPiece[q])) return; dusted++;
    let a0 = w4, b0 = h4, a1 = -1, b1 = -1; c.forEach(q => { const x = q % w4, y = (q / w4) | 0; a0 = Math.min(a0, x); b0 = Math.min(b0, y); a1 = Math.max(a1, x); b1 = Math.max(b1, y); });
    const X0 = Math.max(0, a0 * s - 2 * s), Y0 = Math.max(0, b0 * s - 2 * s), X1 = Math.min(W - 1, (a1 + 1) * s + 2 * s), Y1 = Math.min(H - 1, (b1 + 1) * s + 2 * s);
    if (X1 - X0 < 2 || Y1 - Y0 < 2) return;
    const px = (x, y, ch) => d[(y * W + x) * 4 + ch];
    const fill = [];
    for (let y = Y0 + 1; y < Y1; y++) for (let x = X0 + 1; x < X1; x++) {
      const u = (x - X0) / (X1 - X0), v = (y - Y0) / (Y1 - Y0), rgb = [];
      for (let ch = 0; ch < 3; ch++) { const hz = px(X0, y, ch) * (1 - u) + px(X1, y, ch) * u, vt = px(x, Y0, ch) * (1 - v) + px(x, Y1, ch) * v; rgb.push(Math.round((hz + vt) / 2)); }
      fill.push([(y * W + x) * 4, rgb]);
    }
    fill.forEach(([o, rgb]) => { d[o] = rgb[0]; d[o + 1] = rgb[1]; d[o + 2] = rgb[2]; });
  });
  if (dusted) cx.putImageData(img, 0, 0);
  let x0 = w4, y0 = h4, x1 = -1, y1 = -1;
  comps.forEach((c, i) => { if (keep[i]) c.forEach(q => { const x = q % w4, y = (q / w4) | 0; x0 = Math.min(x0, x); y0 = Math.min(y0, y); x1 = Math.max(x1, x); y1 = Math.max(y1, y); }); });
  if (x1 < 0) { x0 = 0; y0 = 0; x1 = w4 - 1; y1 = h4 - 1; }
  const bx = x0 * s, by = y0 * s, bw = (x1 + 1) * s - bx, bh = (y1 + 1) * s - by;
  const side = Math.max(bw, bh) / FILL, cxm = bx + bw / 2, cym = by + bh / 2;
  const out = new OffscreenCanvas(OUT, OUT), ox = out.getContext('2d'); ox.fillStyle = `rgb(${CREAM})`; ox.fillRect(0, 0, OUT, OUT);
  const sc = OUT / side; ox.imageSmoothingQuality = 'high';
  ox.drawImage(cv, OUT / 2 - cxm * sc, OUT / 2 - cym * sc, W * sc, H * sc);
  // soften any seam where the photo ends inside the square
  const ex = OUT / 2 - cxm * sc, ey = OUT / 2 - cym * sc, ew = W * sc, eh = H * sc;
  const fade = (x, y, w, h, dir) => { const g = dir === 'h' ? ox.createLinearGradient(x, 0, x + w, 0) : ox.createLinearGradient(0, y, 0, y + h); return g; };
  const F = 24;
  [[ex, ey, F, eh, 'h', 1], [ex + ew - F, ey, F, eh, 'h', 0], [ex, ey, ew, F, 'v', 1], [ex, ey + eh - F, ew, F, 'v', 0]].forEach(([x, y, w, h, dir, inFirst]) => {
    if (x + w < 0 || y + h < 0 || x > OUT || y > OUT) return;
    const g = fade(x, y, w, h, dir); g.addColorStop(inFirst ? 0 : 1, `rgba(${CREAM},1)`); g.addColorStop(inFirst ? 1 : 0, `rgba(${CREAM},0)`); ox.fillStyle = g; ox.fillRect(x, y, w, h);
  });
  return { canvas: out, info: { w: bm.width, h: bm.height, bg: bg0, gain: +gain.toFixed(2), box: [bx, by, bw, bh].map(v => Math.round(v / k)), cellsUsed: use.length, dusted } };
};
