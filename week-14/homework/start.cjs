const fs = require('node:fs');
const {spawn,execFileSync} = require('node:child_process');
const {setTimeout:wait} = require('node:timers/promises');
const bin='C:/xampp/mysql/bin/';
const run=(exe,args)=>execFileSync(bin+exe+'.exe',args,{stdio:'inherit'});
const client=['--no-defaults','--host=127.0.0.1','-P13314','-uroot'];
const runtime=__dirname+'/.runtime';
process.chdir(__dirname);
fs.mkdirSync(runtime,{recursive:true});
const opts={windowsHide:true,stdio:['ignore','ignore','inherit']};
let db,web;
function stop(){
    if(web && web.exitCode===null) web.kill();
    if(db && db.exitCode===null && db.pid) {
        try {run('mysqladmin',[...client,'shutdown']);} catch {console.error('Check database shutdown.');}
    }
    web=db=null;
}
process.on('SIGINT',()=>{stop();process.exit()});
async function free(port){
    const server=require('node:net').createServer();
    return new Promise(resolve=>server.once('error',()=>resolve(false))
      .listen(port,'127.0.0.1',()=>server.close(()=>resolve(true))));
}
async function start(){
    const port=8014;
    const url='http://localhost:'+port+'/INS3064/product_app/';
    if (!await free(port)) {
        const response=await fetch(url.replace('localhost','127.0.0.1'),{signal:AbortSignal.timeout(4000)});
        if (!(await response.text()).includes('HOMEWORK 14')) throw Error('Web port unavailable.');
        console.log('Already running at '+url);
        if (!process.argv.includes('--test')) spawn('cmd.exe',['/c','start','',url],{windowsHide:true});
        return;
    }
    if(!await free(13314)) throw Error('The demo database port is in use.');
    if(!fs.existsSync(runtime+'/db/mysql')) run('mysql_install_db',['--datadir='+runtime+'/db','--port=13314']);
    db=spawn(bin+'mysqld.exe',['--no-defaults','--bind-address=127.0.0.1','--port=13314','--datadir='+runtime+'/db'],opts);
    for (let i=0; i<40; i++){
        await wait(250);
        if(db.exitCode!==null) throw Error('Database startup failed.');
        try {execFileSync(bin+'mysql.exe',[...client,'-e','SELECT 1'],{stdio:'ignore',windowsHide:true}); break;} catch {}
    }
    if(db.exitCode!==null) throw Error('Database startup failed.');
    if(!fs.existsSync(runtime+'/db/ins3064_hw14/users.frm'))
        run('mysql',[...client,'-e','source product_app/sql/schema.sql']);
    web=spawn('C:/xampp/php/php.exe',['-d','session.save_path='+runtime,'-d','upload_tmp_dir='+runtime,
      '-S','127.0.0.1:'+port,'-t','product_app/public','router.php'],
      {...opts,env:{...process.env,DB_PORT:'13314',DB_NAME:'ins3064_hw14',DB_USER:'root',DB_PASSWORD:''}});
    await wait(1000);
    const html=await (await fetch(url.replace('localhost','127.0.0.1'))).text();
    if(!html.includes('Form Studio')||web.exitCode!==null) throw Error('Check PHP and MySQL.');
    console.log('Ready at '+url);
    if(process.argv.includes('--test')) return;
    if(process.argv.includes('--serve')) { await new Promise(resolve=>web.once('exit',resolve)); return; }
    if(!process.argv.includes('--preview')) spawn('cmd.exe',['/c','start','',url],{windowsHide:true});
    console.log('Keep this window open. Press Enter to stop after recording.');
    await new Promise(resolve=>process.stdin.once('data',resolve));
}
start().catch(error=>{console.error(error);process.exitCode=1}).finally(stop);
