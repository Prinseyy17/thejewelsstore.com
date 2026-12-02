(function(){
/* Older scripts pin the header 34 px down (inline, !important) to make room for the strip; put it back at the top */
function fix(m){var want='var(--wp-admin--admin-bar--height, 0px)';if(m.style.getPropertyValue('top')!==want||m.style.getPropertyPriority('top')!=='important')m.style.setProperty('top',want,'important');}
function go(){var m=document.getElementById('masthead');if(!m)return;fix(m);if(!m.__tjsNoStrip){m.__tjsNoStrip=new MutationObserver(function(){fix(m);});m.__tjsNoStrip.observe(m,{attributes:true,attributeFilter:['style']});}}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',go);else go();window.addEventListener('load',go);
})();
