(() => {
  const canvas = document.getElementById('maze');
  const ctx = canvas.getContext('2d');
  const size = 16;
  const cell = canvas.width / size;
  const start = {x:0,y:0};
  const goal  = {x:size-1,y:size-1};
  let walls = new Set();
  let pos = {x:0,y:0};
  let moves = 0;
  let startTs = performance.now();
  let finished = false;

  function genWalls() {
    for (let y=0;y<size;y++) {
      for (let x=0;x<size;x++) {
        if ((x===start.x && y===start.y) || (x===goal.x && y===goal.y)) continue;
        if (Math.random() < 0.22) walls.add(`${x},${y}`);
      }
    }
  }

  function draw(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    ctx.strokeStyle = '#1f2937';
    for (let i=0;i<=size;i++){
      ctx.beginPath(); ctx.moveTo(0,i*cell); ctx.lineTo(canvas.width,i*cell); ctx.stroke();
      ctx.beginPath(); ctx.moveTo(i*cell,0); ctx.lineTo(i*cell,canvas.height); ctx.stroke();
    }
    ctx.fillStyle = '#111827';
    walls.forEach(k => { const [x,y] = k.split(',').map(Number); ctx.fillRect(x*cell,y*cell,cell,cell); });
    ctx.fillStyle = '#22d3ee'; ctx.fillRect(start.x*cell,start.y*cell,cell,cell);
    ctx.fillStyle = '#34d399'; ctx.fillRect(goal.x*cell,goal.y*cell,cell,cell);
    ctx.fillStyle = '#f472b6'; ctx.beginPath(); ctx.arc(pos.x*cell+cell/2,pos.y*cell+cell/2,cell*0.3,0,Math.PI*2); ctx.fill();
  }

  function canMove(nx, ny){
    if (nx<0||ny<0||nx>=size||ny>=size) return false;
    return !walls.has(`${nx},${ny}`);
  }

  function onKey(e){
    if (finished) return;
    const k = e.key.toLowerCase();
    let nx = pos.x, ny = pos.y;
    if (k==='arrowup' || k==='w') ny--;
    else if (k==='arrowdown' || k==='s') ny++;
    else if (k==='arrowleft' || k==='a') nx--;
    else if (k==='arrowright' || k==='d') nx++;

    if (nx!==pos.x || ny!==pos.y) {
      if (canMove(nx,ny)) {
        pos.x = nx; pos.y = ny;
        moves++; document.getElementById('moves').textContent = moves;
        if (pos.x===goal.x && pos.y===goal.y) finish();
        draw();
      }
    }
  }

  function tick(){
    if (!finished){
      const ms = performance.now() - startTs;
      document.getElementById('time').textContent = (ms/1000).toFixed(1)+'s';
      requestAnimationFrame(tick);
    }
  }

  async function finish(){
    finished = true;
    const time_ms = Math.round(performance.now() - startTs);
    const score = Math.max(0, Math.round(10000 - (time_ms/10) - moves*50));
    try {
      await fetch('/api/save_score.php', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({ game_id: GAME_ID, moves, time_ms, score })
      });
      alert(`Bravo ! Score ${score} – Temps ${(time_ms/1000).toFixed(2)}s – Mouvements ${moves}`);
    } catch (e) {
      console.error(e); alert('Fin de partie – impossible de sauvegarder.');
    }
  }

  document.getElementById('reset').addEventListener('click', ()=> location.reload());
  window.addEventListener('keydown', onKey);
  genWalls(); draw(); tick();
})();