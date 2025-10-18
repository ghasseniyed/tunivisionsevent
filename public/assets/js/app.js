// Theme toggle
(function(){
  var root = document.documentElement; var key='tv-theme';
  function setTheme(t){ root.setAttribute('data-theme', t); localStorage.setItem(key,t); }
  setTheme(localStorage.getItem(key) || 'dark');
  document.addEventListener('click', function(e){
    var t = e.target.closest('[data-toggle-theme]'); if(!t) return;
    setTheme(root.getAttribute('data-theme')==='dark'?'light':'dark');
  });
})();
// Typewriter
(function(){
  var el = document.querySelector('.slogan'); if(!el) return;
  var text = el.getAttribute('data-text') || el.textContent; el.textContent='';
  var i=0; (function step(){ if(i<=text.length){ el.textContent=text.slice(0,i++); setTimeout(step, 40);} })();
})();
// Particles
(function(){
  var canvas = document.getElementById('particles'); if(!canvas) return;
  var ctx = canvas.getContext('2d'); var W,H,parts=[];
  function resize(){ W=canvas.width=window.innerWidth; H=canvas.height=document.querySelector('.hero').offsetHeight; }
  function rand(a,b){ return Math.random()*(b-a)+a; }
  function init(){ parts=[]; for(let i=0;i<60;i++){ parts.push({x:rand(0,W), y:rand(0,H), r:rand(1,3), vx:rand(-.3,.3), vy:rand(.1,.6), a:rand(.2,.8)});} }
  function draw(){ ctx.clearRect(0,0,W,H); for(let p of parts){ ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fillStyle='rgba(226,0,59,'+p.a+')'; ctx.fill(); p.x+=p.vx; p.y+=p.vy; if(p.y>H||p.x<0||p.x>W){ p.x=rand(0,W); p.y=-10; } } requestAnimationFrame(draw); }
  window.addEventListener('resize', function(){ resize(); init(); }); resize(); init(); draw();
})();
// Scroll reveal
(function(){
  var els=[].slice.call(document.querySelectorAll('.reveal'));
  function onScroll(){ var vh=window.innerHeight; els.forEach(function(el){ var r=el.getBoundingClientRect(); if(r.top<vh-80) el.classList.add('visible');}); }
  window.addEventListener('scroll', onScroll); window.addEventListener('load', onScroll);
})();
