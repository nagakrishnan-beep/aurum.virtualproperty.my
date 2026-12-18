import assert from 'node:assert/strict'
import {PHP} from '@php-wasm/universal'
import {loadNodeRuntime} from '@php-wasm/node'
import {readFileSync} from 'node:fs'
const php=new PHP(await loadNodeRuntime('8.3',{emscriptenOptions:{processId:1}}))
php.mkdir('/web')
php.mkdir('/web/public')
php.writeFile('/web/public/enquiry.php',readFileSync('enquiry.php'))
for(const phone of ['x','0123456789']){
const r=await php.run({code:`<?php
$_SERVER=['DOCUMENT_ROOT'=>'/web/public','REQUEST_METHOD'=>'POST','HTTP_X_AURUM'=>'viewing'];
$_POST=['name'=>'Test','phone'=>'${phone}','type'=>'B','time'=>'weekday-am','consent'=>'yes'];
require '/web/public/enquiry.php';`})
assert.equal(r.httpStatusCode,phone==='x'?422:201)
}
assert.equal(JSON.parse(php.readFileAsText('/web/.aurum-leads/requests.ndjson')).type,'B')
console.log('Validation and private storage passed')
process.exit(0)
