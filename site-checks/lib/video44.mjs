// Homepage tiles and collection pages: do the videos play? Phone and desktop, guest. Usage: <outdir>
import puppeteer from 'puppeteer-core'; import os from 'os'; import path from 'path';
const O=process.argv[2],sleep=ms=>new Promise(r=>setTimeout(r,ms));
const br=await puppeteer.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,userDataDir:path.join(os.tmpdir(),'c'+Date.now())});
for(const [w,m] of [[390,true],[1280,false]])for(const u of ['/','/higher-purity-gold/','/offers/']){const p=await br.newPage();const errs=[];p.on('pageerror',e=>errs.push(e.message));await p.setViewport({width:w,height:844,isMobile:m,hasTouch:m});const r=await p.goto('https://thejewelsstore.com'+u,{waitUntil:'domcontentloaded'});await sleep(5000);
const n=await p.evaluate(()=>document.querySelectorAll('video').length);const out=[];for(let i=0;i<n;i++){await p.evaluate(k=>document.querySelectorAll('video')[k].scrollIntoView({block:'center'}),i);await sleep(3500);out.push(await p.evaluate(k=>{const v=document.querySelectorAll('video')[k];return [(v.currentSrc||'none').split('/').pop(),!v.paused,+v.currentTime.toFixed(1),v.videoWidth].join(' ');},i));if(i===1)await p.screenshot({path:O+'/v44-'+w+'.png'});}
console.log(w,u,r.status(),out,'errors',errs.length,'overflow',await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth));await p.close();}
await br.close();
