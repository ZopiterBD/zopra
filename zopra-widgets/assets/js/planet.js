/* Planet hero: a turning planet with moving light (WebGL), and a pointer that shows the buttons being clicked. */
( function () {
'use strict';
const NOISE = `
float h3(vec3 p){p=fract(p*.3183099+.1);p*=17.;return fract(p.x*p.y*p.z*(p.x+p.y+p.z));}
float n3(vec3 x){vec3 i=floor(x),f=fract(x);f=f*f*(3.-2.*f);
 return mix(mix(mix(h3(i),h3(i+vec3(1,0,0)),f.x),mix(h3(i+vec3(0,1,0)),h3(i+vec3(1,1,0)),f.x),f.y),
            mix(mix(h3(i+vec3(0,0,1)),h3(i+vec3(1,0,1)),f.x),mix(h3(i+vec3(0,1,1)),h3(i+vec3(1,1,1)),f.x),f.y),f.z);}
float fbm(vec3 p){float a=.5,s=0.;for(int i=0;i<7;i++){s+=a*n3(p);p=p*2.03+7.1;a*=.5;}return s;}`;
const VERT = 'attribute vec2 a;void main(){gl_Position=vec4(a,0,1);}';
// drawn once: red = land, green = clouds, blue = city lights, wrapped around a sphere
const MAP = `precision highp float;uniform vec2 S;${NOISE}
void main(){vec2 u=gl_FragCoord.xy/S;float lo=u.x*6.2831853,la=(u.y-.5)*3.1415927;
 vec3 p=vec3(cos(la)*sin(lo),sin(la),cos(la)*cos(lo));
 float land=smoothstep(.49,.56,fbm(p*2.3+4.));
 vec3 w=vec3(fbm(p*3.+1.),fbm(p*3.+9.),fbm(p*3.+17.));
 float c=fbm(p*vec3(3.4,6.2,3.4)+w*2.3+3.);
 c=smoothstep(.47,.76,c)*(.55+.75*fbm(p*17.+w*3.));
 float t=smoothstep(.70,.86,n3(p*150.))*smoothstep(.45,.65,fbm(p*9.+30.))*land;
 gl_FragColor=vec4(land*(.6+.6*fbm(p*14.)),c,t,1.);}`;
const DRAW = `precision highp float;uniform vec2 S,C;uniform float R,T,K,A;uniform vec3 mag,vio,blu,nav;uniform sampler2D M;
float h(vec2 p){return fract(sin(dot(p,vec2(12.9898,78.233)))*43758.5453);}
vec2 sph(vec3 q,float s){return vec2(atan(q.x,q.z)/6.2831853+s,asin(clamp(q.y,-1.,1.))/3.1415927+.5);}
void main(){
 vec2 f=gl_FragCoord.xy,p=(f-C)/R;float d=length(p);
 float t1=.80*sin(T*.30+.9),t2=-.86*sin(T*.23+1.3);           // two lights travel along the horizon
 vec2 s1=vec2(sin(t1),cos(t1)),s2=vec2(sin(t2),cos(t2));
 float g1=length(p-s1),g2=length(p-s2);
 float pulse=1.+.10*sin(T*.9)+.06*sin(T*1.7);
 vec3 c;
 // sky
 vec3 sky=nav*.75;
 sky+=mag*.50*exp(-g1*3.0)*pulse+vio*.62*exp(-g1*1.55);
 sky+=blu*.42*exp(-g2*2.0)+vio*.34*exp(-g2*3.4)*pulse;
 vec2 r=p-s1;float an=atan(r.x,r.y);
 float ray=.5+.5*sin(an*9.+T*.22)*sin(an*17.-T*.31+2.);
 sky+=vio*ray*.16*exp(-g1*1.9);
 vec2 cell=floor(f/(7.*K)),o=fract(f/(7.*K))-.5;float k=h(cell);
 sky+=vec3(.9,.85,1.)*step(.985,k)*smoothstep(.22,.0,length(o))*(.35+.45*sin(T*(.6+k*3.)+k*900.))*smoothstep(.0,.5,d-1.05);
 float hz=max(d-1.,0.);
 float l1=exp(-g1*g1*3.2),l2=exp(-g2*g2*3.2);
 vec3 rim=mix(vio,vec3(1.,.72,1.),l1)*(.30+1.25*l1)+blu*.9*l2;
 sky+=rim*(exp(-hz*26.)*.62+exp(-hz*150.)*.9);
 // planet
 float dd=min(d,.9999);vec3 n=vec3(p*(dd/max(d,1e-4)),sqrt(1.-dd*dd));
 float tl=-.42;vec3 q=vec3(n.x,n.y*cos(tl)-n.z*sin(tl),n.y*sin(tl)+n.z*cos(tl));
 float zr=.30;q.xy=vec2(q.x*cos(zr)-q.y*sin(zr),q.x*sin(zr)+q.y*cos(zr));
 vec4 g=texture2D(M,sph(q,T*.0035));
 float cl=texture2D(M,sph(q,T*.0050+.13)).g;
 float sh=texture2D(M,sph(normalize(q+vec3(.012,.012,0.)),T*.0050+.13)).g;
 vec3 L1=normalize(vec3(s1*1.05,.42)),L2=normalize(vec3(s2*1.05,.30));
 float a1=max(dot(n,L1),0.),a2=max(dot(n,L2),0.);
 vec3 lit=vec3(.95,.72,1.)*pow(a1,1.7)*1.18+vec3(.42,.46,1.)*pow(a2,2.2)*.72;
 vec3 sea=vec3(.040,.035,.20),earth=vec3(.25,.12,.46);
 vec3 su=mix(sea,earth,g.r)*(1.-.45*sh);
 c=su*(lit*1.5+.10);
 c+=vec3(.93,.88,1.)*cl*(lit*.95+.030)*(.75+.5*(cl-sh));
 float night=1.-smoothstep(.10,.55,a1+a2*.6);
 c+=vec3(1.,.42,.95)*g.b*night*(1.-cl)*1.1;
 float fr=pow(1.-n.z,3.2);
 c+=rim*fr*.95;c+=rim*pow(1.-n.z,14.)*.8;
 float e=1.5/R;c=mix(c,sky,smoothstep(1.-e,1.+e,d));
 c*=smoothstep(-.02,.20,f.y/S.y)*.55+.45;                      // calmer at the bottom, behind the strip
 c=mix(nav,c,smoothstep(1.,.84,f.y/S.y));      // meets the header colour at the top
 c=mix(c,c/(1.+max(max(c.r,c.g),c.b)*.22),1.);
 c+=(h(f+fract(T))-.5)/140.;
 gl_FragColor=vec4(c*A+nav*(1.-A),1.);}`;


const start = hero => {
const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
const editing = document.body.classList.contains('elementor-editor-active');
const btns = hero.querySelector('.zc-buttons');
const gap = width => parseFloat(getComputedStyle(hero).getPropertyValue('--zc-horizon')) || (width < 700 ? 46 : 58);
let visible = true;

const cv = hero.querySelector( 'canvas' );
let gl = cv.getContext('webgl', { antialias: false, alpha: false, powerPreference: 'high-performance', failIfMajorPerformanceCaveat: true });
const info = gl && gl.getExtension('WEBGL_debug_renderer_info');
if (info && /swiftshader|llvmpipe|software|basic render/i.test(gl.getParameter(info.UNMASKED_RENDERER_WEBGL))) {
  gl.getExtension('WEBGL_lose_context')?.loseContext(); gl = null;    // drawing on the processor would slow the page down
}
const build = (v, f) => {
  const p = gl.createProgram();
  for (const [t, s] of [[gl.VERTEX_SHADER, v], [gl.FRAGMENT_SHADER, f]]) {
    const o = gl.createShader(t); gl.shaderSource(o, s); gl.compileShader(o); gl.attachShader(p, o);
    if (!gl.getShaderParameter(o, gl.COMPILE_STATUS)) console.warn(gl.getShaderInfoLog(o));
  }
  gl.bindAttribLocation(p, 0, 'a'); gl.linkProgram(p);
  return gl.getProgramParameter(p, gl.LINK_STATUS) ? p : null;
};
const map = gl && build(VERT, MAP), draw = gl && build(VERT, DRAW);
if (map && draw) {
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  gl.enableVertexAttribArray(0); gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);
  const TW = innerWidth > 900 && gl.getParameter(gl.MAX_TEXTURE_SIZE) >= 4096 ? 4096 : 2048, TH = TW / 2;
  const tex = gl.createTexture(), fb = gl.createFramebuffer();
  gl.bindTexture(gl.TEXTURE_2D, tex);
  gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, TW, TH, 0, gl.RGBA, gl.UNSIGNED_BYTE, null);
  gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
  gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
  gl.bindFramebuffer(gl.FRAMEBUFFER, fb);
  gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT0, gl.TEXTURE_2D, tex, 0);
  const at = {}; for (const u of ['S', 'C', 'R', 'T', 'K', 'A', 'mag', 'vio', 'blu', 'nav']) at[u] = gl.getUniformLocation(draw, u);
  const strips = 32; let strip = 0, scale = Math.min(devicePixelRatio || 1, 1.5), slow = 0, last = 0, shown = 0, time = 0;
  let W, H, R, cy, checked = 0;
  const rgb = name => ((getComputedStyle(hero).getPropertyValue(name).trim().match(/^#(..)(..)(..)/) || [0, 'ff', 'ff', 'ff']).slice(1).map(x => parseInt(x, 16) / 255));
  const paint = () => {                                           // the colors come from the widget's settings
    gl.useProgram(draw);
    [['mag', '--zc-light-1'], ['vio', '--zc-light-2'], ['blu', '--zc-light-3'], ['nav', '--zc-sky']].forEach(([u, name]) => gl.uniform3f(at[u], ...rgb(name)));
  };
  const size = () => {
    const b = hero.getBoundingClientRect(), k = btns.getBoundingClientRect();
    W = b.width; H = b.height; cv.width = Math.round(W * scale); cv.height = Math.round(H * scale);
    R = Math.max(W * .62, H * .52);
    const topOf = k.bottom - b.top + gap(W);        // the horizon always sits just under the buttons
    cy = H - topOf - R;
  };
  const frame = now => {
    if (!hero.isConnected) { gl.getExtension('WEBGL_lose_context')?.loseContext(); return; }
    const dt = Math.min((now - last) / 1000, .1); last = now;
    if (!visible) { requestAnimationFrame(frame); return; }
    if (strip < strips) {                                         // prepare the surface a little per frame
      gl.bindFramebuffer(gl.FRAMEBUFFER, fb); gl.viewport(0, 0, TW, TH); gl.useProgram(map);
      gl.uniform2f(gl.getUniformLocation(map, 'S'), TW, TH); gl.enable(gl.SCISSOR_TEST);
      for (let i = 0; i < 2; i++, strip++) { gl.scissor(0, strip * TH / strips, TW, TH / strips); gl.drawArrays(gl.TRIANGLES, 0, 3); }
      gl.disable(gl.SCISSOR_TEST); gl.bindFramebuffer(gl.FRAMEBUFFER, null);
      requestAnimationFrame(frame); return;
    }
    if (shown > 1) { slow = slow * .95 + dt * .05; if (slow > .045 && scale > .6) { scale *= .75; slow = 0; size(); } }
    shown += dt; time += dt;
    gl.viewport(0, 0, cv.width, cv.height); gl.useProgram(draw);
    gl.uniform2f(at.S, cv.width, cv.height); gl.uniform2f(at.C, cv.width / 2, cy * scale);
    gl.uniform1f(at.R, R * scale); gl.uniform1f(at.T, time); gl.uniform1f(at.K, scale);
    if (editing && now - checked > 500) { checked = now; paint(); }
    gl.uniform1f(at.A, still ? 1 : Math.min(shown / .6, 1));
    gl.drawArrays(gl.TRIANGLES, 0, 3); hero.classList.add('is-lit');
    if (!still) requestAnimationFrame(frame);
  };
  size(); paint(); requestAnimationFrame(frame);
  new ResizeObserver(() => { size(); if (still && strip >= strips) requestAnimationFrame(frame); }).observe(hero);
  cv.addEventListener('webglcontextlost', () => hero.classList.remove('is-lit'));
}
else {                                                            // no fast graphics chip: a still planet, with light moved by CSS
  const g = document.createElement('div'); g.className = 'zc-planet__globe'; g.innerHTML = '<b></b><i></i><i></i>'; hero.prepend(g);
  const put = () => {
    const b = hero.getBoundingClientRect(), k = btns.getBoundingClientRect();
    g.style.setProperty('--r', Math.round(Math.max(b.width * .62, b.height * .52)) + 'px');
    g.style.setProperty('--t', Math.round(k.bottom - b.top + gap(b.width)) + 'px');
  };
  put(); new ResizeObserver(put).observe(hero); hero.classList.add('is-soft');
}
new IntersectionObserver(e => { visible = e[0].isIntersecting; }).observe(hero);

// ---------- click ring, for real clicks and for the pointer
const ring = (x, y) => {
  const r = document.createElement('i'); r.className = 'zc-planet__ring'; r.style.left = x + 'px'; r.style.top = y + 'px';
  hero.append(r); setTimeout(() => r.remove(), 700);
};
btns.addEventListener('pointerdown', e => { const b = hero.getBoundingClientRect(); ring(e.clientX - b.left, e.clientY - b.top); });

// ---------- pointer: moves to each button, presses it, and never leaves the hero
const ptr = hero.querySelector('.zc-planet__pointer');
if (!still && ptr && btns.children.length) {
  const list = [...btns.children], wait = ms => new Promise(r => setTimeout(r, ms));
  let real = false;                                               // a visitor's own mouse on the buttons takes over
  btns.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') { real = true; ptr.classList.remove('is-on'); list.forEach(b => b.classList.remove('is-over', 'is-hit')); } });
  btns.addEventListener('pointerleave', () => { real = false; });
  const spot = (el, fx, fy) => { const b = hero.getBoundingClientRect(), r = el.getBoundingClientRect(); return [r.left - b.left + r.width * fx, r.top - b.top + r.height * fy]; };
  const go = ([x, y], ms) => { ptr.style.transitionDuration = ms + 'ms, .25s'; ptr.style.transform = `translate(${x}px,${y}px)`; return wait(ms); };
  const free = async () => { while (hero.isConnected && (real || !visible || document.hidden)) await wait(250); ptr.classList.add('is-on'); };
  const press = async el => {
    await free(); const at = spot(el, .62, .6); await go(at, 1100); if (real) return;
    el.classList.add('is-over'); await wait(350); if (real) return;
    el.classList.add('is-hit'); ptr.classList.add('is-down'); ring(...at); await wait(190);
    el.classList.remove('is-hit'); ptr.classList.remove('is-down'); await wait(1000); el.classList.remove('is-over');
  };
  (async () => {
    await wait(900); go(spot(hero, .16, .62), 0); await wait(60);
    while (hero.isConnected) {
      for (const b of list) await press(b);
      await free(); await go(spot(hero, .80, .66), 1300); await wait(900);
      await free(); await go(spot(hero, .18, .60), 1700); await wait(700);
    }
  })();
}
};

const run = root => root.querySelectorAll('.zc-planet').forEach(hero => {
  if (!hero.zopraReady) { hero.zopraReady = true; start(hero); }
});
run(document);

// In the Elementor editor a widget is printed again after each change.
const editor = () => window.elementorFrontend.hooks.addAction('frontend/element_ready/zopra-planet-hero.default', scope => run(scope[0]));
if (window.elementorFrontend && window.elementorFrontend.hooks) editor();
else if (window.jQuery) window.jQuery(window).on('elementor/frontend/init', editor);
}() );
