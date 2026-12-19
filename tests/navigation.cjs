// Exercise actual Three geometry, picking and controls without a GPU.
const {JSDOM}=require('jsdom'),fs=require('fs'),assert=require('node:assert/strict');
const html=fs.readFileSync('index.html','utf8').replace(/<script async id="threeLib".*?<\/script>/,(_,i)=>'<script>'+fs.readFileSync(fs.readdirSync('.').find(f=>/^three.*\.js$/.test(f)),'utf8')+'</script>')
.replace('new T.WebGLRenderer({canvas,context,antialias:true,alpha:true})','{domElement:canvas,shadowMap:{},setDrawingBufferSize(){},render(scene,camera){scene.updateMatrixWorld();camera.updateMatrixWorld()}}')
.replace('planMaps[showing]??=new T.TextureLoader().load(assets[', 'planMaps[showing]??=((src)=>new T.Texture({src}))(assets[')
.replace('engine={street:', 'window.qa={study,homeTargets,caps,cam,eye,cv,focusHome,get walk(){return walk},get target(){return target}};engine={street:');
async function run(width){
 const errors=[];
 const {window:w}=new JSDOM(html,{url:'https://example.org/#3d',runScripts:'dangerously',pretendToBeVisual:true,beforeParse(w){
  w.innerWidth=width;w.innerHeight=812;w.matchMedia=()=>({matches:false});
  w.fetch=async path=>({ok:true,arrayBuffer:()=>fs.readFileSync(path).buffer});
  w.addEventListener('error',e=>errors.push(e.message));
  const ctx=new Proxy({},{get:(o,k)=>o[k]||(()=>ctx)});
  w.HTMLCanvasElement.prototype.getContext=()=>ctx;
  w.HTMLCanvasElement.prototype.setPointerCapture=()=>{};
  w.HTMLCanvasElement.prototype.getBoundingClientRect=()=>({left:0,top:0,width,height:812});
  w.HTMLMediaElement.prototype.pause=()=>{};
  w.HTMLMediaElement.prototype.play=()=>Promise.resolve();
 }});
 try{
 const wait=ms=>new Promise(done=>setTimeout(done,ms));
 await wait(100);
 const q=w.qa,$=s=>w.document.querySelector(s);
 assert(q);
 function change(el,i){el.selectedIndex=i;el.onchange()}
 for(let i=1;i<=3;i++){
  change($('#filterHomes'),i);assert.equal(q.caps.count,[0,30,118,1][i]);
 }
 change($('#filterHomes'),0);
 change($('#perspective'),1);
 for(let i=0;i<3;i++){
  change($('#explorer div+div select'),i);
  $('#explorer div+div button').click();await wait(90);assert(q.walk.f>0);assert.equal(q.walk.lane,i+1);
  assert(q.eye.position.toArray().every(Number.isFinite))
 }
 change($('#perspective'),0);
 await wait(100);
 const pointer=(type,id,x)=>q.cv['onpointer'+type]({type:'pointer'+type,pointerId:id,clientX:x,clientY:406,button:0});
 const initial=q.target.slice();
 for(let i=0;i<2;i++){pointer('down',1,width/2);pointer('up',1,width/2)}
 assert(q.target[2]<initial[2]);
 const center=q.target[0];
 pointer('down',1,80);pointer('down',2,180);
 pointer('move',1,100);pointer('move',2,200);
 pointer('up',1,100);pointer('up',2,200);
 assert.notEqual(center,q.target[0]);
 $('#resetCamera').click();assert.equal(q.target[2],initial[2]);await wait(120);
 const h=q.homeTargets.find(h=>h.type==='C');
 const point=h.bounds.max.clone().set(0,8,0).applyMatrix4(h.world).project(q.cam);
 q.focusHome({clientX:(point.x+1)*width/2,clientY:(1-point.y)*406});
 assert($('#sheet').textContent.includes('Auvera'));
 w.eval('engine.street()');await wait(80);assert.equal(q.walk.lane,1);
 w.eval('menu(0)');assert.equal(q.walk,null);
 change($('#perspective'),2);assert($('#sheet').textContent.includes('Aurelle'));
 for(let type=0;type<3;type++){
  w.eval('home('+type+');engine.architecture('+type+')');await wait(180);
  assert(w.document.body.classList.contains('plot'));
  const controls=$('#cuts').children;
  assert.equal(controls.length,3);
  for(const floor of [1,2]){
   controls[floor].click();
   assert.equal(controls[floor].getAttribute('aria-pressed'),'true');
   if(type===0){
    const meshes=q.study.children[0].children;
    assert(meshes.every(m=>m.isInstancedMesh&&Array.from(m.instanceMatrix.array).every(Number.isFinite)));
    assert(meshes.reduce((n,m)=>n+m.count,0)>150);
    continue
   }
   assert(q.study.children.length>20);
   const texture=q.study.children[0].material.map;
   assert.equal(texture.image.src.split('/').pop(),JSON.parse(html.match(/const assets=\/\*manifest\*\/(.*);/)[1])['b-'+(13+type)+'.webp']);
   assert.equal(texture.offset.x>.75,floor===2);
   assert(q.study.children.every(m=>m.position.toArray().every(Number.isFinite)));
  }
  controls[0].click();assert.equal(controls[0].getAttribute('aria-pressed'),'true');
 }
 w.eval('menu(0)');$('#dayGo').click();await wait(80);assert(w.document.body.classList.contains('playing'));
 assert.deepEqual(errors,[]);console.log(width,'navigation passed')
 }finally{w.close()}
}
run(390).then(()=>run(1440)).catch(e=>{console.error(e);process.exitCode=1})
