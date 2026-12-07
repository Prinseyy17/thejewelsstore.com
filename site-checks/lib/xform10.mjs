// Utility-rail test rewrite (WPCode site-wide footer script __tjsUtilityRailV3). After every change, the script chased
// the accessibility button's own entrance animation: each frame it measured a slightly different spot, wrote it and
// queued another pass (60-140 passes, each a forced style + layout). Now, while the button (or its widget host) has an
// animation running other than its own position glide, the pass waits for that animation to finish and then positions
// it once. Everything else is unchanged.
export const RAIL_WAIT = "if (element.getAnimations) { var tjsRun = element.getAnimations().concat(element.getRootNode && element.getRootNode().host && element.getRootNode().host.getAnimations ? element.getRootNode().host.getAnimations() : []).filter(function (a) { return a.playState === 'running' && !(a.transitionProperty === 'translate'); }); if (tjsRun.length) { if (!element.__tjsWait) { element.__tjsWait = true; Promise.all(tjsRun.map(function (a) { return a.finished.catch(function () {}); })).then(function () { element.__tjsWait = false; queueUtilityPosition(); }); } return; } }";
export function rail10(h) {
  let n = 0;
  h = h.replace(/(function moveTo\(element, desiredLeft, desiredBottom\) \{\s*if \(!element\) return;)/, (m) => { n++; return m + ' ' + RAIL_WAIT; });
  if (n !== 1) throw new Error('rail10: expected 1 edit, made ' + n);
  return h;
}
