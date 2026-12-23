// Run with Node 24 and jsdom installed in the test environment.
const {JSDOM}=require('jsdom');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const html=fs.readFileSync('index.html','utf8');
const assets=JSON.parse(html.match(/const assets=\/\*manifest\*\/(.*);/)[1]);
for(const [key,path] of Object.entries(assets)){
 const file=fs.readFileSync(path);
 assert(path.includes(require('crypto').createHash('sha256').update(file).digest('hex').slice(0,12)),key);
 if(key.endsWith('.mp4'))assert(file.length<=3000000);
}
async function test(width,timeout){
 let deadline,errors=[];
 const {window:w}=new JSDOM(html,{url:'https://example.org/',runScripts:'dangerously',pretendToBeVisual:true,beforeParse(w){
  w.addEventListener('error',e=>errors.push(e.message));
  w.innerWidth=width;w.innerHeight=812;
  w.matchMedia=()=>({matches:false});
  w.HTMLMediaElement.prototype.play=()=>Promise.reject(Error('Autoplay denied'));
  w.HTMLMediaElement.prototype.pause=()=>{};
  w.HTMLDialogElement.prototype.showModal=function(){this.open=true};
  w.HTMLDialogElement.prototype.close=function(){this.open=false};
  if(!timeout)w.T={};
  w.HTMLCanvasElement.prototype.getContext=()=>null;
  const timer=w.setTimeout.bind(w);
  w.setTimeout=(f,d)=>{if(d===15000)deadline=f;else return timer(f,d)};
  w.fetch=async()=>({status:201,json:async()=>({ok:true})});
 }});
 try{
 const q=s=>w.document.querySelector(s),tap=s=>q(s).click();
 if(timeout)assert.equal(deadline,undefined);
 await Promise.resolve();
 assert.deepEqual(errors,[]);
 assert(q('#arrival').open);tap('#arrival section button');if(timeout)deadline();
 assert.equal(q('[data-tab="0"]').textContent,'Masterplan');
 assert(!q('#staticPlan').hidden);assert.equal(q('#dock').children.length,4);
 tap('#returnHome');assert(q('#arrival').open);assert.equal(q('#arrival h1').textContent,'Aurum Hills');
 tap('#arrival section button'); assert(!q('#arrival'));
 for(const btn of w.document.querySelectorAll('#staticPlan button')){btn.click();assert(q('#sheet h2'));w.closeSheet()}
 tap('[data-tab="1"]');assert(q('#sheet h2'));
 for(const i of [0,1,2]){
  w.menu(2);w.home(i);tap('#sheet .primary');
  const img=q('#gallery img');assert(img.src.endsWith(assets['b-'+(13+i)+'.webp']));
  q('#gallery').close();
 }
 w.menu(4);tap('body>.utilities .locale');
 assert.equal(q('#sheet h2').textContent,'Pertanyaan');
 assert(decodeURIComponent(q('#sheet .wa').href).includes('Banglo (Avera)'));
 const form=q('#viewing');await form.onsubmit({preventDefault(){}});
 assert(w.dataLayer.some(e=>e[1]==='enquiry_submit'));
 assert(!q('#project').open);
 assert(!q('.utilities button:not(.locale)'));
 assert.equal(q('#returnHome').textContent,'Utama');tap('#returnHome');
 assert(q('#arrival').open);assert(!q('#sheet h2'));
 assert.deepEqual(errors,[]);
 console.log(width,timeout?'timeout':'WebGL disabled','passed')
 }finally{w.close()}
}
(async()=>{await test(390,true);await test(1440,false)})()
