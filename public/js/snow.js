(function () {
    'use strict';

    function initSnow() {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        if (document.getElementById('ny-snow') || !document.body) {
            return;
        }

        var canvas = document.createElement('canvas');
        canvas.id = 'ny-snow';
        canvas.setAttribute('aria-hidden', 'true');
        canvas.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:10001;';

        var ctx = canvas.getContext('2d');
        if (!ctx) {
            return;
        }
        document.body.appendChild(canvas);

        var roundSprites = [];
        var crystalSprites = [];

        function createRoundSprite(size) {
            var sprite = document.createElement('canvas');
            sprite.width = size;
            sprite.height = size;
            var sctx = sprite.getContext('2d');
            var c = size / 2;
            var r = size * 0.34;

            sctx.beginPath();
            sctx.arc(c, c, r + 1.2, 0, Math.PI * 2);
            sctx.fillStyle = 'rgba(165, 200, 235, 0.28)';
            sctx.fill();

            sctx.beginPath();
            sctx.arc(c, c, r, 0, Math.PI * 2);
            sctx.fillStyle = 'rgba(255, 255, 255, 0.96)';
            sctx.fill();
            sctx.lineWidth = 1;
            sctx.strokeStyle = 'rgba(115, 165, 215, 0.6)';
            sctx.stroke();

            return { image: sprite, size: size };
        }

        function createCrystalSprite(size) {
            var sprite = document.createElement('canvas');
            sprite.width = size;
            sprite.height = size;
            var sctx = sprite.getContext('2d');
            var c = size / 2;
            var r = size * 0.44;

            function trace() {
                sctx.beginPath();
                for (var i = 0; i < 6; i++) {
                    var angle = (Math.PI / 3) * i - Math.PI / 2;
                    var dx = Math.cos(angle);
                    var dy = Math.sin(angle);
                    sctx.moveTo(c, c);
                    sctx.lineTo(c + dx * r, c + dy * r);

                    var bx = c + dx * r * 0.58;
                    var by = c + dy * r * 0.58;
                    var branchLen = r * 0.28;
                    for (var side = -1; side <= 1; side += 2) {
                        var ba = angle + side * Math.PI * 0.22;
                        sctx.moveTo(bx, by);
                        sctx.lineTo(bx + Math.cos(ba) * branchLen, by + Math.sin(ba) * branchLen);
                    }
                }
            }

            sctx.lineCap = 'round';
            trace();
            sctx.lineWidth = 2.4;
            sctx.strokeStyle = 'rgba(115, 165, 215, 0.5)';
            sctx.stroke();

            trace();
            sctx.lineWidth = 1.3;
            sctx.strokeStyle = 'rgba(255, 255, 255, 0.98)';
            sctx.stroke();

            return { image: sprite, size: size };
        }

        function createSprites() {
            roundSprites = [10, 14, 18].map(createRoundSprite);
            crystalSprites = [16, 22, 28].map(createCrystalSprite);
        }

        var width = 0;
        var height = 0;
        var flakes = [];
        var animationId = null;
        var lastTime = 0;
        var resizeTimer = null;

        function random(min, max) {
            return min + Math.random() * (max - min);
        }

        function createFlake(startAnywhere) {
            var isCrystal = Math.random() < 0.35;
            var pool = isCrystal ? crystalSprites : roundSprites;
            var spriteIndex = Math.floor(random(0, pool.length));
            var depth = (spriteIndex + 0.5) / pool.length;
            var angle = random(0, Math.PI * 2);
            return {
                x: random(-30, width + 30),
                y: startAnywhere ? random(-height * 0.2, height) : random(-50, -10),
                sprite: pool[spriteIndex].image,
                size: pool[spriteIndex].size * random(0.75, 1.1),
                crystal: isCrystal,
                angle: angle,
                spin: random(-0.5, 0.5),
                speed: random(28, 58) * (0.55 + depth * 0.7),
                swayAmplitude: random(12, 38) * (0.6 + depth * 0.5),
                swaySpeed: random(0.35, 0.95),
                phase: random(0, Math.PI * 2),
                opacity: random(0.8, 1)
            };
        }

        function populate() {
            var count = Math.min(120, Math.max(26, Math.round(width / 14)));
            flakes = [];
            for (var i = 0; i < count; i++) {
                flakes.push(createFlake(true));
            }
        }

        function resize() {
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = Math.round(width * dpr);
            canvas.height = Math.round(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            populate();
        }

        function animate(time) {
            var dt = Math.min((time - lastTime) / 1000, 0.05);
            lastTime = time;
            animationId = requestAnimationFrame(animate);

            var wind = Math.sin(time * 0.00011) * 16;
            ctx.clearRect(0, 0, width, height);

            for (var i = 0; i < flakes.length; i++) {
                var f = flakes[i];
                f.phase += f.swaySpeed * dt;
                f.y += f.speed * dt;
                f.x += (Math.cos(f.phase) * f.swayAmplitude * f.swaySpeed + wind) * dt;

                if (f.y - f.size > height + 10) {
                    flakes[i] = createFlake(false);
                    continue;
                }
                if (f.x < -60) {
                    f.x = width + 40;
                } else if (f.x > width + 60) {
                    f.x = -40;
                }

                ctx.globalAlpha = f.opacity;
                if (f.crystal) {
                    f.angle += f.spin * dt;
                    ctx.save();
                    ctx.translate(f.x, f.y);
                    ctx.rotate(f.angle);
                    ctx.drawImage(f.sprite, -f.size / 2, -f.size / 2, f.size, f.size);
                    ctx.restore();
                } else {
                    ctx.drawImage(f.sprite, f.x - f.size / 2, f.y - f.size / 2, f.size, f.size);
                }
            }
            ctx.globalAlpha = 1;
        }

        function start() {
            if (animationId === null && !document.hidden) {
                lastTime = performance.now();
                animationId = requestAnimationFrame(animate);
            }
        }

        function stop() {
            if (animationId !== null) {
                cancelAnimationFrame(animationId);
                animationId = null;
            }
        }

        createSprites();
        resize();
        start();

        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(resize, 150);
        });
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stop();
            } else {
                start();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSnow);
    } else {
        initSnow();
    }
})();
