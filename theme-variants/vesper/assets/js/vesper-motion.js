/* Vesper motion: finite entrances and viewport reveals, plus lightweight scroll progress.
 * Nothing is hidden waiting for intersection or for images to download. */
(() => {
    const init = () => {
        if (!document.body.classList.contains('vesper-theme')) return;
        const preference = matchMedia('(prefers-reduced-motion: reduce)');
        if (preference.matches || !Element.prototype.animate) return;
        const mobile = matchMedia('(max-width: 600px)');
        const ease = 'cubic-bezier(.16,1,.3,1)';
        const running = new Set();
        const seen = new WeakSet();
        let observer, frame = 0, stopped = false;
        function play(element, keyframes, duration = 650, delay = 0) {
            if (!element || stopped || preference.matches || element.contains(document.activeElement)) return;
            const animation = element.animate(keyframes, {
                duration:mobile.matches?Math.min(duration,650):duration,
                delay:mobile.matches?Math.min(delay,140):delay,
                easing:ease, fill:'backwards'
            });
            running.add(animation);
            animation.onfinish = animation.oncancel = () => running.delete(animation);
        }
        const rise = (el,delay=0,distance=24,duration=720) => play(el,[
            {opacity:.12,transform:'translateY('+distance+'px)'},
            {opacity:1,transform:'translateY(0)'}
        ],duration,delay);
        const revealImage = el => play(el,[
            {clipPath:'inset(0 0 14% 0 round 18px)',opacity:.55},
            {clipPath:'inset(0 0 0 0 round 0px)',opacity:1}
        ],900);
        // The hero enters in a short, intentional sequence rather than one generic fade.
        const hero = document.querySelector('.v-hero');
        if (hero && hero.getBoundingClientRect().bottom > 0 && scrollY < innerHeight*.6) {
            const content=hero.querySelector('.v-hero-content');
            rise(content?.querySelector('.v-kicker'),30,12,450);
            content?.querySelectorAll('.v-title-line>span').forEach((el,i)=>play(el,[
                {transform:'translateY(108%)',opacity:.35},{transform:'translateY(0)',opacity:1}
            ],850,70+i*100));
            rise(content?.querySelector('p'),210,20,650);
            rise(content?.querySelector('.v-actions'),280,18,650);
            rise(content?.querySelector('.v-hero-index'),340,12,650);
            const image=hero.querySelector('.v-hero-image');
            play(image,[{clipPath:'inset(0 0 0 12%)',opacity:.45},{clipPath:'inset(0 0 0 0)',opacity:1}],1000);
            play(image?.querySelector('img'),[{transform:'scale(1.16)'},{transform:'scale(1.07)'}],1400);
            rise(image?.querySelector('.v-image-caption'),450,14,650);
        } else {
            const inner=document.querySelector('.inner-hero>.wrap');
            if(inner && scrollY<100)rise(inner,0,18,650);
            const blockHero=document.querySelector('.hero-copy');
            if(blockHero && scrollY<100)rise(blockHero,0,22,750);
        }
        function reveal(el,delay=0) {
            if(el.matches('.v-section-top,.v-story-copy,.v-final>div:first-child')){
                [...el.children].forEach((child,i)=>rise(child,delay+Math.min(i,3)*65,20,740));
            } else if(el.matches('.v-bento-photo,.v-story-photo')){
                revealImage(el);
                rise(el.querySelector('.v-bento-overlay,.v-story-tag'),120,18,700);
            } else if(el.matches('.v-cross')){
                play(el.querySelector('svg'),[{opacity:.2,transform:'scale(.78) rotate(-12deg)'},{opacity:1,transform:'scale(1) rotate(0)'}],1050,100);
                const rings=el.querySelectorAll('circle');
                rings.forEach((ring,i)=>{
                    const length=2*Math.PI*Number(ring.getAttribute('r'));
                    play(ring,[{strokeDasharray:length,strokeDashoffset:length},{strokeDasharray:length,strokeDashoffset:0}],1250,i*140);
                });
            } else {
                rise(el,delay,el.matches('.content-card,.v-bento-link')?30:20,el.matches('.v-event')?550:750);
            }
        }
        const selector='main .v-section-top,main .v-bento>*,main .content-card,main .v-story-photo,main .v-story-copy,main .v-events>div:first-child,main .v-event,main .v-final>div,main .section-heading,main .quick-card,main .event,main .schedule-panel,main .feature-inner>div';
        function observe(scope=document) {
            if(!observer)return;
            scope.querySelectorAll(selector).forEach(el=>{
                if(seen.has(el)||el.closest('.md-slider,.slick-slider')||el.matches('.v-bento-schedule .schedule-panel'))return;
                seen.add(el);
                const rect=el.getBoundingClientRect();
                if(rect.bottom<=0||rect.top<innerHeight*.88)return;
                observer.observe(el);
            });
        }
        if('IntersectionObserver' in window){
            observer=new IntersectionObserver(entries=>{
                let index=0;
                entries.forEach(entry=>{
                    if(!entry.isIntersecting)return;
                    observer.unobserve(entry.target);
                    reveal(entry.target,Math.min(index++,4)*75);
                });
            },{threshold:0,rootMargin:'0px 0px -9% 0px'});
            observe();
        }
        // Only the progress strip and visible hero image are updated on scroll.
        const progress=document.createElement('div');
        progress.className='v-reading-progress';
        progress.setAttribute('aria-hidden','true');
        document.body.append(progress);
        const heroImage=hero?.querySelector('.v-hero-image');
        function tick(){
            frame=0;
            if(stopped)return;
            const total=document.documentElement.scrollHeight-innerHeight;
            progress.style.transform='scaleX('+Math.max(0,Math.min(1,total>0?scrollY/total:0))+')';
            if(heroImage){
                const rect=hero.getBoundingClientRect();
                const travel=Math.min(heroImage.clientHeight*.028,22);
                const shift=!mobile.matches&&rect.bottom>0?Math.min(travel,Math.max(0,-rect.top)*.06):0;
                heroImage.style.setProperty('--v-hero-shift',shift+'px');
            }
        }
        function schedule(){if(!frame&&!stopped)frame=requestAnimationFrame(tick);}
        tick();
        window.addEventListener('scroll',schedule,{passive:true});
        window.addEventListener('resize',schedule,{passive:true});
        window.addEventListener('pageshow',schedule);
        // Stop active entrance animations if keyboard focus enters them.
        document.addEventListener('focusin',event=>{
            running.forEach(animation=>{
                if(animation.effect?.target?.contains(event.target))animation.cancel();
            });
        });
        preference.addEventListener?.('change',event=>{
            if(!event.matches)return;
            stopped=true;observer?.disconnect();running.forEach(animation=>animation.cancel());
            if(frame)cancelAnimationFrame(frame);
            progress.remove();heroImage?.style.removeProperty('--v-hero-shift');
            window.removeEventListener('scroll',schedule);
            window.removeEventListener('resize',schedule);
            window.removeEventListener('pageshow',schedule);
        });
    };
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
