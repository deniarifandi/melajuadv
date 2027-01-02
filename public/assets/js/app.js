(()=>{
    if(document.documentElement.dataset.scrollReset==='top'){
      const resetScroll=()=>{
        const root=document.documentElement;
        const previousBehavior=root.style.scrollBehavior;
        root.style.scrollBehavior='auto';
        window.scrollTo(0,0);
        requestAnimationFrame(()=>{
          root.style.scrollBehavior=previousBehavior;
          if('scrollRestoration' in history)history.scrollRestoration='auto';
        });
      };
      window.addEventListener('pageshow',resetScroll,{once:true});
    }
    document.documentElement.classList.add('js');
    const reducedMotion=matchMedia('(prefers-reduced-motion: reduce)');
    const escapeHtml=(value)=>String(value??'').replace(/[&<>"']/g,ch=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
    function setupReveal(){
      const targets=[...document.querySelectorAll('main section, .hero-copy > *, .unit-card, .fact, .vehicle-panel, .vehicle-copy, .review-card, .price-card, .step, .requirement-panel, .terms-grid details, .partner-card, .legal, .contact, .support, .explore-inner')];
      targets.forEach((el,i)=>{if(!el.classList.contains('reveal')){el.classList.add('reveal');if(i%4)el.classList.add('reveal-delay-'+(i%4))}});
      if(reducedMotion.matches){targets.forEach(el=>el.classList.add('is-visible'));return}
      const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target)}}),{threshold:.05,rootMargin:'0px 0px -8% 0px'});
      targets.forEach(el=>observer.observe(el));
    }
    setupReveal();
    const assets=window.MELAJU_ASSETS||{};
    document.getElementById('brandLogo').src=assets.logo;
    document.getElementById('footerLogo').src=assets.logo;
    // Favicon brand MELAJU ADV ditetapkan statis agar tidak fallback ke initial browser.
    document.getElementById('bikeImage').src=assets.bike;
    document.getElementById('heroImage').src=assets.bromoHero;
    document.querySelector('.hero-backdrop').style.setProperty('--hero-bg',`url("${assets.bromoHero}")`);
    document.getElementById('year').textContent=new Date().getFullYear();

    // ---- Galeri foto (dari database) ----
    const galleryItems=Array.isArray(window.MELAJU_GALLERY)?window.MELAJU_GALLERY:[];
    const track=document.getElementById('galleryTrack'),galleryCounter=document.getElementById('galleryCounter'),galleryPause=document.getElementById('galleryPause');
    if(galleryItems.length){
      const PHOTO_COUNT=galleryItems.length;
      let activePhoto=0, galleryPaused=false, galleryDragging=false, galleryScrollTimer=0, galleryJumping=false;
      const galleryReduced=matchMedia('(prefers-reduced-motion: reduce)');
      const cardHTML=(item,index,decorative)=>{
        const n=String(index+1).padStart(2,'0');
        const caption=escapeHtml(item.caption);
        const post=escapeHtml(item.link||'#');
        const image=escapeHtml(item.image||'');
        return `<a class="gallery-card" href="${post}" target="_blank" rel="noopener" ${decorative?'aria-hidden="true" tabindex="-1"':''} aria-label="Foto ${n}: ${caption}. Buka unggahan Instagram"><img src="${image}" loading="lazy" decoding="async" alt="${decorative?'':caption+' di Bromo bersama MELAJU ADV'}"><span class="gallery-caption"><span><small>${n} · BROMO</small><strong>${caption}</strong></span><span class="num">@melaju.adv <svg class="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg></span></span></a>`;
      };
      track.innerHTML=galleryItems.map((it,i)=>cardHTML(it,i,true)).join('')+galleryItems.map((it,i)=>cardHTML(it,i,false)).join('')+galleryItems.map((it,i)=>cardHTML(it,i,true)).join('');
      track.querySelectorAll('.gallery-card').forEach((card,i)=>{card.classList.add('reveal');if(i>=PHOTO_COUNT&&i<PHOTO_COUNT*2)card.classList.add('is-visible')});
      const galleryCards=()=>Array.from(track.querySelectorAll('.gallery-card'));
      function updateGalleryCounter(){galleryCounter.textContent=`Foto ${String(activePhoto+1).padStart(2,'0')} dari ${PHOTO_COUNT}`}
      function cardLeft(index){const card=galleryCards()[index];return card?card.offsetLeft-track.offsetLeft:0}
      function scrollToLogical(index,smooth=true){
        activePhoto=(index+PHOTO_COUNT)%PHOTO_COUNT; updateGalleryCounter();
        const visualIndex=PHOTO_COUNT+activePhoto;
        track.scrollTo({left:cardLeft(visualIndex),behavior:smooth&&!galleryReduced.matches?'smooth':'auto'});
      }
      function recenterMiddle(index){
        galleryJumping=true;
        track.scrollTo({left:cardLeft(PHOTO_COUNT+index),behavior:'auto'});
        requestAnimationFrame(()=>{galleryJumping=false;updateGalleryCounter()});
      }
      function syncAfterScroll(){
        if(galleryJumping||galleryDragging)return;
        const cards=galleryCards(); if(!cards.length)return;
        const target=track.scrollLeft+track.clientWidth*.08;
        let nearest=0, distance=Infinity;
        cards.forEach((card,i)=>{const d=Math.abs(card.offsetLeft-track.offsetLeft-target);if(d<distance){distance=d;nearest=i}});
        activePhoto=((nearest-PHOTO_COUNT)%PHOTO_COUNT+PHOTO_COUNT)%PHOTO_COUNT;
        updateGalleryCounter();
        if(nearest<PHOTO_COUNT||nearest>=PHOTO_COUNT*2)recenterMiddle(activePhoto);
      }
      function queueGallerySync(){clearTimeout(galleryScrollTimer);galleryScrollTimer=setTimeout(syncAfterScroll,galleryReduced.matches?30:180)}
      function galleryStep(dir){scrollToLogical(activePhoto+dir,true)}
      document.getElementById('galleryPrev').addEventListener('click',()=>galleryStep(-1));
      document.getElementById('galleryNext').addEventListener('click',()=>galleryStep(1));
      galleryPause.addEventListener('click',()=>{galleryPaused=!galleryPaused;galleryPause.innerHTML=galleryPaused?'<svg class="ic-arrow" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>':'<svg class="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>';galleryPause.setAttribute('aria-label',galleryPaused?'Lanjutkan galeri':'Jeda galeri');galleryPause.setAttribute('aria-pressed',String(galleryPaused))});
      track.addEventListener('scroll',queueGallerySync,{passive:true});
      track.addEventListener('pointerdown',()=>{galleryDragging=true},{passive:true});
      track.addEventListener('pointerup',()=>{galleryDragging=false;queueGallerySync()},{passive:true});
      track.addEventListener('pointercancel',()=>{galleryDragging=false;queueGallerySync()},{passive:true});
      track.addEventListener('scrollend',()=>{if(!galleryDragging)syncAfterScroll()});
      updateGalleryCounter();
      requestAnimationFrame(()=>recenterMiddle(0));
      let galleryInView=true;new IntersectionObserver(es=>{es.forEach(e=>{galleryInView=e.isIntersecting})},{threshold:.1}).observe(track);setInterval(()=>{if(!galleryPaused&&galleryInView&&!galleryReduced.matches&&!galleryDragging)galleryStep(1)},2000);
      galleryReduced.addEventListener?.('change',()=>{if(galleryReduced.matches)syncAfterScroll()});
    } else {
      galleryCounter.textContent='Belum ada foto';
      document.getElementById('galleryPrev').disabled=true;
      document.getElementById('galleryPause').disabled=true;
      document.getElementById('galleryNext').disabled=true;
    }

    // ---- Menu mobile ----
    const toggle=document.getElementById('menuToggle'),nav=document.getElementById('nav');
    toggle.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Tutup menu':'Buka menu');toggle.innerHTML=open?'<svg class="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>':'<svg class="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>'});
    nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Buka menu');toggle.innerHTML='<svg class="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>'}));
    const closeNavDropdowns=()=>{nav.querySelectorAll('.nav-dropdown.open').forEach(dd=>{dd.classList.remove('open');const b=dd.querySelector('.nav-dropbtn');if(b)b.setAttribute('aria-expanded','false')})};
    nav.querySelectorAll('.nav-dropdown').forEach(dd=>{
      const btn=dd.querySelector('.nav-dropbtn');
      if(!btn)return;
      btn.addEventListener('click',(e)=>{
        e.stopPropagation();
        const willOpen=!dd.classList.contains('open');
        closeNavDropdowns();
        if(willOpen){dd.classList.add('open');btn.setAttribute('aria-expanded','true')}
      });
    });
    nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',closeNavDropdowns));
    document.addEventListener('click',(e)=>{if(!nav.contains(e.target))closeNavDropdowns()});
    document.addEventListener('keydown',(e)=>{if(e.key==='Escape')closeNavDropdowns()});

    // ---- Ulasan customer (dari database) ----
    const reviewItems=Array.isArray(window.MELAJU_REVIEWS)?window.MELAJU_REVIEWS:[];
    const stage=document.getElementById('reviewStage'),counter=document.getElementById('reviewCounter'),pause=document.getElementById('reviewPause'),region=document.getElementById('ulasan');
    if(reviewItems.length){
      const pages=Array.from({length:Math.ceil(reviewItems.length/2)},(_,i)=>reviewItems.slice(i*2,i*2+2));
      let page=0,animating=false,paused=false,hovered=false,focused=false,inView=true;
      const reduced=matchMedia('(prefers-reduced-motion: reduce)');
      const pageHTML=(index)=>`<div class="review-page" role="list">${pages[index].map(r=>{
        const rating=Math.max(1,Math.min(5,parseInt(r.rating,10)||5));
        return `<article class="review-card" role="listitem"><div class="review-card-top"><span class="stars" aria-label="${rating} dari 5 bintang">${'★'.repeat(rating)}${'☆'.repeat(5-rating)}</span><small>GOOGLE MAPS · ${rating}/5</small></div><blockquote>“${escapeHtml(r.text)}”</blockquote><div class="review-author"><strong>${escapeHtml(r.name)}</strong><span>Ulasan MELAJU ADV</span></div></article>`;
      }).join('')}</div>`;
      function render(){stage.innerHTML=pageHTML(page);counter.textContent=`Ulasan ${page*2+1}–${Math.min(page*2+2,reviewItems.length)} dari ${reviewItems.length}`}
      function lockStageHeight(){let max=0;const cur=stage.innerHTML;pages.forEach((_,i)=>{stage.innerHTML=pageHTML(i);max=Math.max(max,stage.offsetHeight)});stage.innerHTML=cur;if(max>0){stage.style.minHeight=max+'px'}}
      function change(dir){if(animating)return;const next=(page+dir+pages.length)%pages.length;if(reduced.matches){page=next;render();return}animating=true;if(!stage.style.minHeight)lockStageHeight();const old=stage.querySelector('.review-page');if(old){old.classList.add('review-page-exit')}setTimeout(()=>{page=next;render();const np=stage.querySelector('.review-page');if(np){np.classList.add('review-page-enter')}setTimeout(()=>{animating=false},450)},280)}
      render();
      document.getElementById('reviewPrev').addEventListener('click',()=>change(-1));
      document.getElementById('reviewNext').addEventListener('click',()=>change(1));
      pause.addEventListener('click',()=>{paused=!paused;pause.innerHTML=paused?'<svg class="ic-arrow" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>':'<svg class="ic-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>';pause.setAttribute('aria-label',paused?'Lanjutkan carousel ulasan':'Jeda carousel ulasan');pause.setAttribute('aria-pressed',String(paused))});
      region.addEventListener('mouseenter',()=>hovered=true);region.addEventListener('mouseleave',()=>hovered=false);stage.addEventListener('pointerdown',()=>{hovered=true},{passive:true});stage.addEventListener('pointerup',()=>{hovered=false},{passive:true});stage.addEventListener('pointercancel',()=>{hovered=false},{passive:true});stage.addEventListener('touchstart',()=>{hovered=true},{passive:true});stage.addEventListener('touchend',()=>{hovered=false},{passive:true});region.addEventListener('focusin',()=>focused=true);region.addEventListener('focusout',e=>{if(!region.contains(e.relatedTarget))focused=false});
      new IntersectionObserver(es=>{es.forEach(e=>{inView=e.isIntersecting})},{threshold:.15}).observe(region);setInterval(()=>{if(!paused&&!hovered&&!focused&&inView&&!reduced.matches)change(1)},2000);
      reduced.addEventListener?.('change',()=>{if(reduced.matches)render()});let __rzT;addEventListener('resize',()=>{clearTimeout(__rzT);__rzT=setTimeout(()=>{stage.style.minHeight='';lockStageHeight()},180)},{passive:true});requestAnimationFrame(()=>lockStageHeight());
    } else {
      stage.innerHTML='<p class="review-footnote">Belum ada ulasan untuk ditampilkan.</p>';
      counter.textContent='Belum ada ulasan';
      document.getElementById('reviewPrev').disabled=true;
      document.getElementById('reviewPause').disabled=true;
      document.getElementById('reviewNext').disabled=true;
    }
  })();
