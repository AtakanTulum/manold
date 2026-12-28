<button class="chat-toggle" id="chat-toggle" type="button" aria-expanded="false" data-i18n="supportButton">✦ Destek</button>
<a class="whatsapp-float" href="<?= e(whatsapp_link($whatsappNumber, 'Merhaba, ManOld destek ekibinden yardım almak istiyorum.')) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp üzerinden ManOld destek ekibine yaz" data-i18n="whatsappSupport">WhatsApp destek</a>
<section class="chat-panel" id="chat-panel" aria-label="ManOld destek sohbeti">
    <div class="chat-head"><div><strong>ManOld destek</strong><span data-i18n="chatStatus">Çevrimiçi · Sana nasıl yardımcı olabiliriz?</span></div><button class="chat-close" id="chat-close" type="button" aria-label="Sohbeti kapat" data-i18n-aria="closeChat">×</button></div>
    <div class="chat-messages" id="chat-messages" aria-live="polite"><div class="chat-message" data-i18n="chatWelcome">Merhaba! Ürünler, beden seçimi, kargo ve iade hakkında yardımcı olabilirim. Ne merak ediyorsun?</div></div>
    <form class="chat-form" id="chat-form"><input id="chat-input" type="text" data-i18n-placeholder="chatInputPlaceholder" placeholder="Bir soru yaz..." autocomplete="off" aria-label="Mesajınız"><button type="submit" data-i18n="sendButton">Gönder</button></form>
</section>
