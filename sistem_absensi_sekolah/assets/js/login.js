// Lightweight particle network for login background
(function(){
    const canvas = document.getElementById('particles-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let w = canvas.width = window.innerWidth;
    let h = canvas.height = window.innerHeight;

    const cfg = {
        // stronger density multiplier for a much denser animation
        count: Math.max(80, Math.floor((w*h)/80000 * 3.6)),
        maxDist: 140,
        speed: 0.45,
        nodeRadius: 1.2,
        lineWidth: 0.75,
    };

    let nodes = [];
    let dust = []; // tiny subtle specks for depth

    function rand(min, max){ return Math.random()*(max-min)+min }

    function init(){
        nodes = [];
        for(let i=0;i<cfg.count;i++){
            nodes.push({
                x: rand(0,w),
                y: rand(0,h),
                vx: rand(-cfg.speed,cfg.speed),
                vy: rand(-cfg.speed,cfg.speed),
                // slightly varied radius
                r: cfg.nodeRadius * rand(0.5,1.05),
            });
        }
        // add a number of larger accent nodes for variety
        for(let j=0;j<Math.floor(cfg.count*0.12); j++){
            nodes.push({ x: rand(0,w), y: rand(0,h), vx: rand(-cfg.speed,cfg.speed), vy: rand(-cfg.speed,cfg.speed), r: cfg.nodeRadius * rand(1.6,3.2) });
        }
        // small dust specks for subtle motion (no connecting lines)
        dust = [];
        for(let k=0;k<Math.floor(cfg.count*0.6); k++){
            dust.push({ x: rand(0,w), y: rand(0,h), vx: rand(-cfg.speed*0.25,cfg.speed*0.25), vy: rand(-cfg.speed*0.25,cfg.speed*0.25), r: rand(0.4,0.9), a: rand(0.02,0.14) });
        }
    }

    function resize(){
        w = canvas.width = window.innerWidth;
        h = canvas.height = window.innerHeight;
        cfg.count = Math.max(14, Math.floor((w*h)/80000));
        init();
    }

    function step(){
        ctx.clearRect(0,0,w,h);
        // draw subtle dust specks first (behind nodes)
        for(let d=0; d<dust.length; d++){
            const s = dust[d];
            s.x += s.vx; s.y += s.vy;
            if (s.x < -20) s.x = w + 20;
            if (s.x > w + 20) s.x = -20;
            if (s.y < -20) s.y = h + 20;
            if (s.y > h + 20) s.y = -20;
            ctx.beginPath();
            ctx.fillStyle = 'rgba(255,255,255,'+ (s.a*0.9) +')';
            ctx.arc(s.x,s.y,s.r,0,Math.PI*2);
            ctx.fill();
        }

        // draw nodes and connecting lines
        for(let i=0;i<nodes.length;i++){
            const a = nodes[i];
            // move
            a.x += a.vx; a.y += a.vy;
            if (a.x < -50) a.x = w + 50;
            if (a.x > w + 50) a.x = -50;
            if (a.y < -50) a.y = h + 50;
            if (a.y > h + 50) a.y = -50;

            // node circle
            ctx.beginPath();
            ctx.fillStyle = 'rgba(255,255,255,0.9)';
            ctx.arc(a.x,a.y,a.r,0,Math.PI*2);
            ctx.fill();

            // connect
            for(let j=i+1;j<nodes.length;j++){
                const b = nodes[j];
                const dx = a.x - b.x;
                const dy = a.y - b.y;
                const dist = Math.sqrt(dx*dx + dy*dy);
                if (dist < cfg.maxDist){
                    const t = 1 - (dist / cfg.maxDist);
                    ctx.beginPath();
                    ctx.strokeStyle = 'rgba(255,255,255,' + (0.05 + 0.35 * t) + ')';
                    ctx.lineWidth = cfg.lineWidth * (0.5 + 0.9*t);
                    ctx.moveTo(a.x,a.y);
                    ctx.lineTo(b.x,b.y);
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(step);
    }

    window.addEventListener('resize', function(){
        clearTimeout(window._partResize);
        window._partResize = setTimeout(resize, 200);
    });

    init();
    step();
})();
