(() => {
    const init = () => {
        const widget = document.getElementById('md-preview');
        const source = document.getElementById('md-preview-config');
        if (!widget || !source) return;
        let config;
        try { config = JSON.parse(source.textContent); } catch { return; }
        const root = document.documentElement;
        const details = widget.querySelector('details');
        const toggle = widget.querySelector('summary');
        const paletteButtons = [...widget.querySelectorAll('[data-preview-palette]')];
        const colorInputs = [...widget.querySelectorAll('[data-preview-color]')];
        const fontInputs = [...widget.querySelectorAll('[data-preview-font]')];
        const sizeInput = widget.querySelector('[data-preview-size]');
        const status = widget.querySelector('.md-preview-status');
        const keys = ['primary','secondary','accent','background','ink'];
        const storageKey = 'theme-studio-preview-v1:' + config.slug;
        const original = {};
        const tokenKeys = [...keys,'on-primary','on-secondary','on-accent','heading','body','text-size'];
        tokenKeys.forEach(key => { original[key] = [root.style.getPropertyValue('--'+key),root.style.getPropertyPriority('--'+key)]; });
        const hex = value => typeof value === 'string' && /^#[0-9a-f]{6}$/i.test(value);
        const luminance = color => {
            const c = color.slice(1).match(/../g).map(x=>parseInt(x,16)/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4);
            return c[0]*.2126+c[1]*.7152+c[2]*.0722;
        };
        const contrast = (a,b) => (Math.max(luminance(a),luminance(b))+.05)/(Math.min(luminance(a),luminance(b))+.05);
        const textColor = color => {
            const l=luminance(color);
            return (l+.05)/.05 > 1.05/(l+.05) ? '#111111' : '#ffffff';
        };
        const saved = () => ({palette:config.saved.palette,colors:Object.fromEntries(keys.map(k=>[k,config.tokens[k]])),heading:config.saved.heading,body:config.saved.body,size:config.saved.size});
        const clean = value => {
            const base = saved();
            if (!value || typeof value !== 'object') return base;
            base.palette=Object.hasOwn(config.palettes,value.palette)?value.palette:'custom';
            keys.forEach(k=>{if(hex(value.colors?.[k]))base.colors[k]=value.colors[k];});
            ['heading','body'].forEach(k=>{if(Object.hasOwn(config.fonts,value[k]))base[k]=value[k];});
            if(Number.isFinite(value.size))base.size=Math.max(16,Math.min(22,value.size));
            return base;
        };
        let state=saved();
        let temporary=false;
        try { const item=sessionStorage.getItem(storageKey); if(item){state=clean(JSON.parse(item));temporary=true;} } catch {}
        function paint(){
            if(temporary){
                keys.forEach(k=>root.style.setProperty('--'+k,state.colors[k]));
                ['primary','secondary','accent'].forEach(k=>root.style.setProperty('--on-'+k,textColor(state.colors[k])));
                ['heading','body'].forEach(k=>root.style.setProperty('--'+k,config.fonts[state[k]]));
                root.style.setProperty('--text-size',state.size+'px');
            } else {
                tokenKeys.forEach(k=>{const [value,priority]=original[k];if(value)root.style.setProperty('--'+k,value,priority);else root.style.removeProperty('--'+k);});
            }
            paletteButtons.forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.previewPalette===state.palette)));
            colorInputs.forEach(i=>{i.value=state.colors[i.dataset.previewColor];});
            fontInputs.forEach(i=>{i.value=state[i.dataset.previewFont];});
            sizeInput.value=state.size;
            widget.querySelector('[data-preview-size-label]').textContent=state.size+'px';
            const ratio=contrast(state.colors.ink,state.colors.background);
            status.textContent=(temporary?'Temporary preview. ':'Saved design. ')+'Text contrast '+ratio.toFixed(2)+':1'+(ratio<4.5?' — low contrast.':'');
        }
        function change(){
            temporary=true;
            try{sessionStorage.setItem(storageKey,JSON.stringify(state));}catch{}
            paint();
        }
        paletteButtons.forEach(b=>b.addEventListener('click',()=>{
            const key=b.dataset.previewPalette,p=config.palettes[key];
            if(!p)return;
            state.palette=key;
            keys.forEach((k,i)=>state.colors[k]=p[i+1]);
            change();
        }));
        colorInputs.forEach(i=>i.addEventListener('input',()=>{state.colors[i.dataset.previewColor]=i.value;state.palette='custom';change();}));
        fontInputs.forEach(i=>i.addEventListener('change',()=>{state[i.dataset.previewFont]=i.value;change();}));
        sizeInput.addEventListener('input',()=>{state.size=Number(sizeInput.value);change();});
        widget.querySelector('[data-preview-reset]').addEventListener('click',()=>{
            temporary=false;state=saved();
            try{sessionStorage.removeItem(storageKey);}catch{}
            paint();
        });
        const close=()=>{details.open=false;toggle.focus({preventScroll:true});};
        widget.querySelector('[data-preview-close]').addEventListener('click',close);
        widget.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.stopPropagation();close();}});
        document.addEventListener('pointerdown',e=>{if(details.open&&!widget.contains(e.target))details.open=false;});
        paint();
        widget.hidden=false;
    };
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
