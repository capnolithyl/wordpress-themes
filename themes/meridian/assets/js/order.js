jQuery(function ($) {
 $('.md-sortable').sortable({handle:'.dashicons-menu',axis:'y'});
 $('.md-order').on('click','.md-up,.md-down',function(){const item=$(this).closest('li');if($(this).hasClass('md-up')){const prev=item.prev();if(prev.length)item.insertBefore(prev);}else{const next=item.next();if(next.length)item.insertAfter(next);}this.focus();});
 $('.md-save-order').on('click',function(){const btn=$(this),section=btn.closest('section'),status=section.find('.md-status');btn.prop('disabled',true);status.text('Saving…');$.post(MeridianOrder.url,{action:'meridian_save_order',nonce:MeridianOrder.nonce,type:section.data('type'),kind:section.data('order-kind'),ids:JSON.stringify(section.find('li').map(function(){return $(this).data('id');}).get())}).done(r=>status.text(r.data?.message||'Saved.')).fail(r=>status.text(r.responseJSON?.data?.message||'Could not save.')).always(()=>btn.prop('disabled',false));});
});
