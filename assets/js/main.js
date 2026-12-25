const cover=document.getElementById('cover');
const music=document.getElementById('weddingMusic');
const musicButton=document.getElementById('musicToggle');
const youtubeHost=document.getElementById('youtubeMusicPlayer');
let isPlaying=false;
let youtubePlayer=null;
let youtubeReady=false;
let wantsYoutubePlayback=false;

if(youtubeHost){
  const youtubeId=youtubeHost.dataset.youtubeId;
  const tag=document.createElement('script');
  tag.src='https://www.youtube.com/iframe_api';
  document.head.appendChild(tag);
  window.onYouTubeIframeAPIReady=()=>{
    youtubePlayer=new YT.Player('youtubeMusicPlayer',{
      height:'0',width:'0',videoId:youtubeId,
      playerVars:{autoplay:0,controls:0,disablekb:1,playsinline:1,rel:0},
      events:{
        onReady:()=>{
          youtubeReady=true;
          if(wantsYoutubePlayback){youtubePlayer.playVideo();isPlaying=true;musicButton?.classList.add('is-playing');musicButton?.setAttribute('aria-pressed','true');}
        },
        onStateChange:(event)=>{
          if(event.data===YT.PlayerState.ENDED){youtubePlayer.seekTo(0);if(isPlaying)youtubePlayer.playVideo();}
        }
      }
    });
  };
}
async function startMusic(){
  if(youtubeHost){
    wantsYoutubePlayback=true;
    if(youtubeReady){youtubePlayer.playVideo();isPlaying=true;musicButton?.classList.add('is-playing');musicButton?.setAttribute('aria-pressed','true');}
    return;
  }
  if(!music || !music.querySelector('source')?.getAttribute('src')) return;
  try{await music.play();isPlaying=true;musicButton?.classList.add('is-playing');musicButton?.setAttribute('aria-pressed','true');}
  catch(e){alert('Musik tidak dapat diputar. Periksa link MP3 atau izin akses Google Drive.');}
}
function stopMusic(){
  if(youtubeHost && youtubeReady){youtubePlayer.pauseVideo();}
  else if(music){music.pause();}
  wantsYoutubePlayback=false;isPlaying=false;musicButton?.classList.remove('is-playing');musicButton?.setAttribute('aria-pressed','false');
}
document.getElementById('openInvitation')?.addEventListener('click',async()=>{
  cover.classList.add('is-closed');
  await startMusic();
});
musicButton?.addEventListener('click',async()=>{
  if(isPlaying){stopMusic();}else{await startMusic();}
});
const countdown=document.querySelector('.count-section');
if(countdown){const target=new Date(countdown.dataset.date).getTime();const tick=()=>{let n=Math.max(0,target-Date.now());const values={days:Math.floor(n/86400000),hours:Math.floor(n%86400000/3600000),minutes:Math.floor(n%3600000/60000),seconds:Math.floor(n%60000/1000)};Object.entries(values).forEach(([k,v])=>{const el=document.getElementById(k);if(el)el.textContent=String(v).padStart(2,'0')});};tick();setInterval(tick,1000);}
const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('shown');observer.unobserve(entry.target);}}),{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));
document.getElementById('copyBank')?.addEventListener('click',async()=>{const value=document.getElementById('bankNumber').textContent.trim();try{await navigator.clipboard.writeText(value);document.getElementById('copyBank').textContent='Berhasil disalin';}catch(e){alert('Nomor rekening: '+value);}});
