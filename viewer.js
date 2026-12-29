var img = document.getElementById('full');
img.onclick = function () { document.fullscreenElement ? document.exitFullscreen() : img.requestFullscreen && img.requestFullscreen(); };
function move(id) { var a = document.getElementById(id); if (a) location.href = a.href; }
document.addEventListener('keydown', function (e) {
  if (e.target.tagName === 'INPUT') return;
  if (e.key === 'ArrowLeft') move('prev');
  if (e.key === 'ArrowRight') move('next');
});
var x = 0;
img.addEventListener('touchstart', function (e) { x = e.touches[0].clientX; });
img.addEventListener('touchend', function (e) {
  var d = e.changedTouches[0].clientX - x;
  if (Math.abs(d) > 60) move(d > 0 ? 'prev' : 'next');
});
