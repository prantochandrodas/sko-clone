(() => {
 const translate = window.ui;
 const excluded = 'script,style,code,textarea,input,[contenteditable],[data-no-translate]';
 const translated = new WeakMap();
 const text = node => {
   if (translated.get(node) === node.nodeValue || node.parentElement?.closest(excluded)) { return; }
   const keyword = window.normalizeTranslationKeyword(node.nodeValue.trim().replace(/\s+/g, ' '));
   if (!window.translations[keyword]) { return; }
   const value = translate(keyword);
   if (value !== keyword) { node.nodeValue = node.nodeValue.replace(node.nodeValue.trim(), value); }
   translated.set(node, node.nodeValue);
 };
 const visit = root => {
   if (root.nodeType === Node.TEXT_NODE) { text(root); return; }
   if (root.nodeType !== Node.ELEMENT_NODE || root.matches(excluded)) { return; }
   const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
   let node; while ((node = walker.nextNode())) { text(node); }
   [root,...root.querySelectorAll('[placeholder],[title],[aria-label]')].forEach(element => {
     ['placeholder','title','aria-label'].forEach(attribute => {
       const keyword = window.normalizeTranslationKeyword(element.getAttribute(attribute) || '');
       if (keyword && window.translations[keyword]) { element.setAttribute(attribute,translate(keyword)); }
     });
   });
 };
 document.addEventListener('DOMContentLoaded', () => {
   document.querySelectorAll('.locale-switch select').forEach(select => select.addEventListener('change', () => select.form.requestSubmit()));
   visit(document.body);
   const observer = new MutationObserver(records => records.forEach(record => {
     if (record.type === 'characterData') { visit(record.target); }
     else { record.addedNodes.forEach(visit); }
   }));
   observer.observe(document.body,{childList:true,subtree:true,characterData:true});
 });
})();
