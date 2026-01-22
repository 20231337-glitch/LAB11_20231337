window.__toastClose = function(){
  var t = document.getElementById('toast');
  if(!t) return;
  t.style.opacity = '0';
  t.style.transform = 'translateY(8px)';
  setTimeout(function(){ t.remove(); }, 160);
};

(function(){
  var t = document.getElementById('toast');
  if(!t) return;
  setTimeout(function(){ window.__toastClose(); }, 3200);
})();