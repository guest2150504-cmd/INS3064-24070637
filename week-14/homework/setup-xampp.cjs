const fs = require('node:fs');
const path = require('node:path');
const {execFileSync, spawn} = require('node:child_process');
const {setTimeout: wait} = require('node:timers/promises');
process.chdir(__dirname);

const database = 'ins3064_hw14';
const dest = 'C:/xampp/htdocs/INS3064/homework14';
const url = 'http://localhost/INS3064/homework14/';
const data = path.resolve('.runtime/db');
const bin = 'C:/xampp/mysql/bin/';
const port = 3306;
const tables = ['users','products','categories','login_attempts'];
const args = p => ['--no-defaults','--host=127.0.0.1','--port='+p,'-uroot'];
function client(name, params, input) {
    try {
        return execFileSync(bin+name+'.exe', params, {
            windowsHide:true, stdio:['pipe','pipe','pipe'], input, maxBuffer:64*1024*1024
        });
    } catch (err) {
        const code=err.stderr?.toString().match(/ERROR [0-9]+.*?at line [0-9]+|ERROR [0-9]+/);
        throw Error(name+' failed: '+(code?.[0] || err.code || 'check XAMPP and local database access'));
    }
}
function sql(p, query) {
    return client('mysql',[...args(p),'--connect-timeout=2','-N','-B','-e',query]).toString().trim();
}
function counts(p) {
    return sql(p,'USE ins3064_hw14; SELECT (SELECT COUNT(*) FROM users), (SELECT COUNT(*) FROM products), (SELECT COUNT(*) FROM categories), (SELECT COUNT(*) FROM login_attempts)');
}
function checkSource(p) {
    try {
        const actual=fs.realpathSync(sql(p,'SELECT @@datadir')).toLowerCase();
        return actual===fs.realpathSync(data).toLowerCase();
    } catch {return false;}
}
async function exportCatalog() {
    let child;
    let source = [13314,13325].find(checkSource);
    if (!source) {
        source = 13325;
        child = spawn(bin+'mysqld.exe',['--no-defaults','--bind-address=127.0.0.1',
            '--port='+source,'--datadir='+data],{windowsHide:true,stdio:'ignore'});
    }
    try {
        for (let i=0;i<30 && !checkSource(source);i++) {
            if(child && child.exitCode!==null) break;
            await wait(300);
        }
        if(!checkSource(source)) throw Error('Cannot read the previous catalog. Close the private demo and try again.');
        const dump = client('mysqldump',[...args(source),'--single-transaction','--skip-add-drop-table',
            '--skip-triggers','--skip-comments','--default-character-set=utf8mb4',database,...tables]);
        if(!dump.length) throw Error('Empty export. Original data preserved.');
        return { dump, expected:counts(source) };
    } finally {
        if(child && child.exitCode===null && checkSource(source)) client('mysqladmin',[...args(source),'shutdown']);
    }
}

async function prepareDatabase() {
    const actual=fs.realpathSync(sql(port,'SELECT @@datadir')).toLowerCase();
    if(actual!==fs.realpathSync('C:/xampp/mysql/data').toLowerCase()) throw Error('Port 3306 is not the expected XAMPP database.');
    const exists=sql(port,"SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME='ins3064_hw14'")==='1';
    const existing=exists ? sql(port,'SHOW TABLES FROM ins3064_hw14') : '';
    if (existing) {
        if (!tables.every(t=>existing.split(/\s+/).includes(t))) throw Error('Partial schema detected. Existing tables were left unchanged.');
        sql(port,'SELECT auth_version,remember_expires FROM ins3064_hw14.users LIMIT 0');
        console.log('Using the existing database without changing its rows.');
    } else {
        let expected;
        if (fs.existsSync(path.join(data,database,'users.frm'))) {
            console.log('Restoring the local catalog into the empty XAMPP database...');
            const saved=await exportCatalog();
            expected=saved.expected;
            if(!exists) sql(port,'CREATE DATABASE ins3064_hw14 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            client('mysql',[...args(port),'--default-character-set=utf8mb4',database],saved.dump);
        } else {
            if (fs.existsSync(path.join(data,database))) throw Error('Previous catalog appears incomplete. Check the original database first.');
            console.log('Initializing the sample catalog...');
            client('mysql',[...args(port),'--default-character-set=utf8mb4'],fs.readFileSync('product_app/sql/schema.sql'));
            expected='0\t23\t3\t0';
        }
        if(counts(port)!==expected) throw Error('Counts differ. The original data is unchanged.');
    }
    console.log('Users, products, categories, login attempts:', counts(port));
}
function copySite() {
    if(!fs.existsSync(dest)) {
        fs.cpSync('product_app',dest,{recursive:true,errorOnExist:true,force:false});
    }
    for(const name of ['index.php','public/index.php','public/.htaccess','config/database.php','app/core/RateLimiter.php']){
        if(!fs.readFileSync(path.join(dest,name)).equals(fs.readFileSync(path.join('product_app',name))))
            throw Error('Different site already present. No files overwritten.');
    }
}
async function main(){
    if(!process.argv.includes('--database-only')) {
        const apache=await fetch('http://localhost/',{signal:AbortSignal.timeout(5000),redirect:'manual'});
        if(!apache.headers.get('server')?.includes('Apache')) throw Error('Start Apache on port 80 in XAMPP.');
    }
    await prepareDatabase();
    if(process.argv.includes('--database-only')) return;
    copySite();
    const page=await fetch(url,{signal:AbortSignal.timeout(8000)});
    if(!page.ok||!(await page.text()).includes('HOMEWORK 14')) throw Error('Check Apache mod_rewrite and .htaccess.');
    console.log('Ready: '+url);
    console.log('Database: http://localhost/phpmyadmin/index.php?route=/database/structure&db=ins3064_hw14');
    if(!process.argv.includes('--check'))spawn('explorer.exe',[url],{windowsHide:true,detached:true,stdio:'ignore'}).unref();
}
main().catch(e=>{
    console.error(e.message);
    console.error('Start Apache and MySQL in XAMPP Control Panel. Keep the original project folder.');
    process.exitCode=1;
});
