/* Slow, finite cathedral-inspired reveals. No dependency or scroll hijacking. */
(() => {
    const init=()=>{
        if(!document.body.classList.contains('aureum-theme'))return;
        const preference=matchMedia('(prefers-reduced-motion: reduce)');
        if(preference.matches||!Element.prototype.animate)return;
        const mobile=matchMedia('(max-width:600px)');
        const running=new Set();
        let observer,frame=0,stopped=false;
        function play(el,frames,duration=850,delay=0){
            if(!el||stopped||preference.matches||el.contains(document.activeElement))return;
            const a=el.animate(frames,{duration:mobile.matches?Math.min(duration,700):duration,delay:mobile.matches?Math.min(delay,150):delay,easing:'cubic-bezier(.22,.75,.2,1)',fill:'backwards'});
            running.add(a);a.onfinish=a.oncancel=()=>running.delete(a);
        }
        const rise=(el,delay=0)=>play(el,[{opacity:.2,transform:'translateY(17px)'},{opacity:1,transform:'none'}],900,delay);
        const hero=document.querySelector('.au-hero');
        const photo=hero?.querySelector('.au-hero-photo');
        if(hero&&scrollY<150){
            const copy=hero.querySelector('.au-hero-copy');
            [...copy.children].forEach((el,i)=>rise(el,Math.min(i,5)*95));
            play(photo?.querySelector('img'),[{transform:'scale(1.13)',opacity:.65},{transform:'scale(1.065)',opacity:1}],1700);
            play(hero.querySelector('.au-hero-frame'),[{opacity:0},{opacity:1}],1300,120);
            rise(hero.querySelector('.au-scroll'),500);
        }else if(scrollY<100)rise(document.querySelector('.inner-hero>.wrap,.hero-copy'));
        if('IntersectionObserver' in window){
            observer=new IntersectionObserver(entries=>{
                let i=0;
                entries.forEach(entry=>{
                    if(!entry.isIntersecting)return;
                    observer.unobserve(entry.target);
                    const el=entry.target,delay=Math.min(i++,3)*85;
                    if(el.matches('.au-arch-frame,.au-reflection-copy')){
                        play(el,[{opacity:.35,transform:'translateY(12px)'},{opacity:1,transform:'none'}],1100,delay);
                    }else rise(el,delay);
                });
            },{threshold:0,rootMargin:'0px 0px -6% 0px'});
            document.querySelectorAll('main .au-welcome-copy,main .au-arch-frame,main .au-worship-copy,main .au-schedule,main .au-heading,main .content-card,main .au-reflection-copy,main .au-event,main .section-heading,main .feature-inner>div').forEach(el=>{
                if(!el.closest('.md-slider,.slick-slider')&&el.getBoundingClientRect().top>innerHeight*.92)observer.observe(el);
            });
        }
        function tick(){
            frame=0;if(stopped||!photo)return;
            const rect=hero.getBoundingClientRect();
            photo.style.setProperty('--au-shift',(!mobile.matches&&rect.bottom>0?Math.min(photo.clientHeight*.026,22,Math.max(0,-rect.top)*.045):0)+'px');
        }
        const schedule=()=>{if(!frame&&!stopped)frame=requestAnimationFrame(tick);};
        if(photo){tick();window.addEventListener('scroll',schedule,{passive:true});window.addEventListener('resize',schedule,{passive:true});}
        document.addEventListener('focusin',e=>running.forEach(a=>{if(a.effect?.target?.contains(e.target))a.cancel();}));
        preference.addEventListener?.('change',e=>{
            if(!e.matches)return;stopped=true;observer?.disconnect();running.forEach(a=>a.cancel());if(frame)cancelAnimationFrame(frame);photo?.style.removeProperty('--au-shift');window.removeEventListener('scroll',schedule);window.removeEventListener('resize',schedule);
        });
    };
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
