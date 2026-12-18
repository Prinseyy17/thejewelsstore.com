// Open the phone menu drawer as a guest and screenshot it. node shots126b.mjs <outdir>
import puppeteer from 'puppeteer-core';
const O=process.argv[2];const br=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:'new'});
const p=await br.newPage();await p.setViewport({width:390,height:844,isMobile:true,hasTouch:true});
await p.setUserAgent('Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36');
await p.goto('https://thejewelsstore.com/bespoke/',{waitUntil:'networkidle2'});await new Promise(r=>setTimeout(r,2500));
await p.evaluate(()=>document.querySelector('.trigger-off-canvas').click());await new Promise(r=>setTimeout(r,1500));
await p.screenshot({path:O+'/drawer-m.jpg',quality:70});
console.log(await p.evaluate(()=>{const d=document.querySelector('.velvet-offcanvas-drawer');const s=getComputedStyle(d);return s.backgroundColor+' | '+s.backgroundImage.slice(0,200)}));
await br.close();
