// Desktop opening (761px and up), ported from the preview's royalJourney scroll scene.
// While the stacked photos scroll, a pinned layer adds a colour wash, a sketch of the next
// photo drawn from its edges, a circular reveal of that photo, and falling headlines.
(() => {
  const desktop = matchMedia('(min-width: 761px)');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const tones = ['#e9b949', '#e86a24', '#20315f'];
  let started = false;

  function start() {
    const run = document.getElementById('journey');
    if (started || !run || !desktop.matches) return;
    started = true;
    const pin = run.querySelector('.Run_pin');
    const wash = run.querySelector('.Run_wash');
    const ink = run.querySelector('.Run_ink');
    const heads = [...run.querySelectorAll('.Run_drop')];
    const photos = [...run.querySelectorAll('.Run_sheet figure img')];
    const clamp = x => Math.min(1, Math.max(0, x));
    const smooth = x => x * x * (3 - 2 * x);
    const ease = v => smooth(clamp(v));

    run.querySelectorAll('.Run_sheet').forEach((sheet, k) => sheet.style.setProperty('--tint', tones[k]));

    // a line sketch of each photo, from its edges and darks
    const etchings = photos.map((photo, index) => {
      const canvas = document.createElement('canvas');
      ink.appendChild(canvas);
      photo.loading = 'eager';
      if (!reduced.matches) photo.decode().then(() => {
        const w = canvas.width = 1280, h = canvas.height = Math.round(w * photo.naturalHeight / photo.naturalWidth);
        const ctx = canvas.getContext('2d');
        ctx.drawImage(photo, 0, 0, w, h);
        const pixels = ctx.getImageData(0, 0, w, h).data;
        const image = ctx.createImageData(w, h), dst = image.data;
        for (let i = w * 4; i < pixels.length - w * 4; i += 4) {
          const edge = Math.abs(pixels[i + 5] - pixels[i - 3]) + Math.abs(pixels[i + 4 * w + 1] - pixels[i - 4 * w + 1]);
          dst[i] = index === 2 ? 245 : 11; dst[i + 1] = index === 2 ? 248 : 28; dst[i + 2] = index === 2 ? 255 : 66;
          dst[i + 3] = Math.max(0, edge - 11) * 2.4 + (255 - pixels[i + 1]) * .19;
        }
        ctx.putImageData(image, 0, 0);
      }).catch(() => canvas.remove());
      return canvas;
    });

    // the photo opening through a growing circle inside the sketch
    const lenses = photos.map(photo => {
      const lens = document.createElement('div');
      lens.className = 'Run_lens';
      const img = document.createElement('img');
      img.src = photo.src; img.alt = '';
      lens.appendChild(img); ink.appendChild(lens);
      return lens;
    });

    function paint() {
      if (reduced.matches || !desktop.matches) return;
      const h = pin.offsetHeight || 1;
      const x = (parseFloat(getComputedStyle(pin).top) - run.getBoundingClientRect().top) / h;
      const k = x < 1.27 ? 0 : x < 2.65 ? 1 : 2;
      const p = clamp((x - [.04, 1.39, 2.74][k]) / .96);
      wash.style.backgroundColor = tones[k];
      etchings.forEach((canvas, j) => canvas.hidden = j !== k);
      const trace = ease((p - .1) / .54);
      ink.style.maskImage = 'linear-gradient(90deg,transparent ' + (101 - 85 * trace) + '%,black ' + (137 - 77 * trace) + '%)';
      ink.style.transform = 'scale(' + (1.14 - .14 * trace) + ')';
      const expand = ease((p - .31) / .47);
      lenses.forEach((lens, j) => {
        lens.hidden = j !== k;
        if (j !== k) return;
        lens.style.clipPath = 'circle(' + expand * 57 + '% at 70% 52%)';
        lens.style.opacity = String(Math.min(1, expand * 3));
        lens.firstChild.style.transform = 'scale(' + (1.09 - .09 * expand) + ')';
      });
      ink.style.opacity = String(.89 * ease((p - .08) / .22));
      wash.style.clipPath = 'inset(' + 100 * (1 - ease(p / .42)) + '% 0 ' + 100 * ease((p - .56) / .44) + '% 0)';
      heads.forEach((el, n) => {
        const out = n === k;
        el.style.visibility = out || n === k + 1 ? 'visible' : 'hidden';
        if (!out && n !== k + 1) return;
        [...el.children].forEach((line, m) => {
          const u = out ? ease((p - .055 + .008 * m) / .32) : ease((p - .282 + .008 * m) / .31);
          line.style.transform = 'translate3d(0,' + (out ? u : u - 1) * h * .21 + 'px,0)';
          line.style.opacity = out ? 1 - ease(u * 1.15) : ease(u * 1.25);
        });
      });
    }
    addEventListener('scroll', paint, { passive: true });
    addEventListener('resize', paint);
    paint();
  }

  // after React has hydrated the page; also if the window grows to desktop width later
  addEventListener('load', start);
  desktop.addEventListener('change', start);
})();
