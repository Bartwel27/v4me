<?php
  require "../dologin.php";
  require "../assets/php/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<style>
  :root{
    --ink:#2b2620;
    --cream:#f7f1e8;
    --moss:#41523f;
    --moss-deep:#2c3a2a;
    --blush:#e7b9a8;
    --gold:#b9904a;
    --rust:#b6453a;
    --line:rgba(43,38,32,0.12);
  }
  *{box-sizing:border-box;margin:0;padding:0;}
  html,body{height:100%;}
  body{
    background:var(--cream);
    height:100vh; height:100dvh;
    display:flex; align-items:center; justify-content:center;
    font-family:'Inter',sans-serif; color:var(--ink);
    -webkit-tap-highlight-color:transparent; overflow:hidden;
  }
  .device{
    width:430px; max-width:100vw; height:100vh; height:100dvh;
    background:var(--cream); overflow:hidden; position:relative;
    display:flex; flex-direction:column; margin:0 auto;
  }

  .screen{ display:none; flex-direction:column; flex:1; min-height:0; }
  .screen.active{ display:flex; }

  .topbar{ padding:6px 20px 12px; flex-shrink:0; }
  .topbar-row{ display:flex; align-items:flex-start; justify-content:space-between; gap:10px; }
  .topbar .eyebrow{
    font-size:11px; letter-spacing:0.14em; text-transform:uppercase;
    color:var(--moss); font-weight:600;
  }
  .topbar h1{
    font-family:'Fraunces',serif; font-weight:600; font-size:26px;
    margin-top:2px; letter-spacing:-0.01em;
  }
  .topbar h1 em{ font-style:italic; color:var(--gold); font-weight:500; }
  .topbar .sub{ font-size:12.5px; color:rgba(43,38,32,0.6); margin-top:4px; }

  .topbar-actions{ display:flex; flex-direction:column; gap:6px; align-items:flex-end; flex-shrink:0; }
  .votes-pill{
    display:flex; align-items:center; gap:6px; background:var(--moss-deep); color:var(--cream);
    border:none; padding:7px 12px; border-radius:100px; font-weight:700; font-size:12px;
    font-family:inherit; cursor:pointer; white-space:nowrap;
  }
  .votes-pill b{ font-family:'Fraunces',serif; font-size:13px; }
  .donate-btn{
    display:flex; align-items:center; gap:6px; background:var(--gold); color:#fff;
    border:none; padding:7px 12px; border-radius:100px; font-weight:700; font-size:12px;
    font-family:inherit; cursor:pointer; white-space:nowrap;
  }

  .scroll{ flex:1; overflow-y:auto; -webkit-overflow-scrolling:touch; }
  .scroll::-webkit-scrollbar{ display:none; }

  /* Category cards */
  .cat-card{
    display:flex; align-items:center; gap:14px; margin:0 20px 12px; padding:14px;
    background:#fff; border:1px solid var(--line); border-radius:18px; cursor:pointer;
  }
  .cat-card .cat-icon{
    width:46px; height:46px; border-radius:14px; background:var(--blush);
    display:flex; align-items:center; justify-content:center; font-size:21px; flex-shrink:0;
  }
  .cat-card .cat-info{ flex:1; min-width:0; }
  .cat-card h3{ font-family:'Fraunces',serif; font-size:15.5px; font-weight:600; }
  .cat-card p{ font-size:11.5px; color:rgba(43,38,32,0.55); margin-top:2px; }
  .cat-card .cat-status{ font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.04em; margin-top:6px; color:var(--gold); }
  .cat-card .cat-status.done{ color:var(--moss-deep); }
  .cat-card .chev{ color:rgba(43,38,32,0.3); font-size:18px; flex-shrink:0; }

  /* Nominee list */
  .back-row{ display:flex; align-items:center; gap:10px; padding:0 20px 10px; flex-shrink:0; }
  .back-btn{
    border:none; background:#fff; border:1px solid var(--line); width:34px; height:34px;
    border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:15px;
  }
  .nominee-row{
    display:flex; align-items:center; gap:12px; margin:0 20px 10px; padding:12px;
    background:#fff; border-radius:16px; border:1px solid var(--line);
  }
  .nominee-row.voted{ border-color:var(--moss); background:rgba(65,82,63,0.06); }
  .n-av{
    width:44px; height:44px; border-radius:50%; background:var(--blush); color:var(--moss-deep);
    display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px; flex-shrink:0;
  }
  .n-info{ flex:1; min-width:0; }
  .n-info .n-name{ font-family:'Fraunces',serif; font-size:14.5px; font-weight:600; }
  .n-info .n-role{ font-size:11px; color:rgba(43,38,32,0.5); margin-top:1px; }
  .n-votes{ font-size:10.5px; color:var(--gold); font-weight:700; margin-top:3px; }
  .n-vote-btn{
    border:none; cursor:pointer; font-family:inherit; font-weight:700; font-size:11.5px;
    padding:9px 14px; border-radius:100px; background:var(--moss-deep); color:var(--cream); flex-shrink:0;
  }
  .n-vote-btn.voted{ background:var(--moss); }

  /* Results */
  .podium{ display:flex; align-items:flex-end; justify-content:center; gap:10px; padding:10px 20px 18px; flex-shrink:0; }
  .podium .p-col{ text-align:center; width:96px; }
  .podium .p-av{
    width:56px; height:56px; border-radius:50%; background:var(--blush); color:var(--moss-deep);
    display:flex; align-items:center; justify-content:center; font-weight:700; font-size:16px;
    border:3px solid #fff; box-shadow:0 4px 10px rgba(0,0,0,0.15); margin:0 auto;
  }
  .podium .p-name{ font-family:'Fraunces',serif; font-size:12px; font-weight:600; margin-top:6px; line-height:1.2; }
  .podium .p-votes{ font-size:10.5px; color:var(--moss-deep); font-weight:700; }
  .podium .bar{ background:var(--moss); border-radius:10px 10px 0 0; margin-top:8px; }
  .podium .p-col.first .bar{ height:60px; background:var(--gold); }
  .podium .p-col.second .bar{ height:42px; }
  .podium .p-col.third .bar{ height:26px; background:var(--blush); }
  .podium .rank{ font-family:'Fraunces',serif; font-style:italic; color:#fff; font-weight:700; font-size:12px; padding-top:4px; }
  .results-cat{ padding:14px 20px 4px; }
  .results-cat .rc-title{ font-family:'Fraunces',serif; font-size:15px; font-weight:600; margin-bottom:8px; }
  .result-row{ padding:8px 20px; }
  .result-row .rr-top{ display:flex; justify-content:space-between; font-size:12px; margin-bottom:5px; }
  .result-row .rr-top b{ font-family:'Fraunces',serif; font-size:13px; font-weight:600; }
  .result-row .rr-bar{ height:7px; border-radius:6px; background:rgba(65,82,63,0.12); overflow:hidden; }
  .result-row .rr-fill{ height:100%; background:var(--moss); border-radius:6px; }
  .cat-divider{ height:1px; background:var(--line); margin:12px 20px 0; }

  /* Guests */
  .guest-row{ display:flex; align-items:center; gap:12px; padding:12px 20px; border-bottom:1px solid var(--line); }
  .guest-row .g-av{
    width:38px; height:38px; border-radius:50%; background:var(--blush); color:var(--moss-deep);
    display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0;
  }
  .guest-row .g-name{ font-weight:600; font-size:13.5px; }
  .guest-row .g-sub{ font-size:11px; color:rgba(43,38,32,0.5); margin-top:1px; }
  .guest-row .g-status{ margin-left:auto; font-size:10.5px; font-weight:700; padding:5px 10px; border-radius:100px; }
  .g-status.voted{ background:rgba(65,82,63,0.12); color:var(--moss-deep); }
  .g-status.pending{ background:rgba(182,69,58,0.1); color:var(--rust); }
  .invite-btn{
    margin:14px 20px; background:var(--moss-deep); color:var(--cream); border:none;
    padding:13px; border-radius:14px; font-weight:600; font-size:13px; cursor:pointer; flex-shrink:0;
  }

  .tabbar{
    flex-shrink:0; display:flex; justify-content:space-around; align-items:center;
    padding:10px 10px 18px; border-top:1px solid var(--line); background:var(--cream);
  }
  .tab{
    display:flex; flex-direction:column; align-items:center; gap:3px; font-size:10px;
    color:rgba(43,38,32,0.4); font-weight:600; border:none; background:none; cursor:pointer; font-family:inherit;
  }
  .tab.active{ color:var(--moss-deep); }
  .tab .dot{ width:5px;height:5px;border-radius:50%; background:var(--gold); opacity:0; }
  .tab.active .dot{ opacity:1; }
  .tab svg{ width:22px; height:22px; }

  .toast{
    position:absolute; left:50%; bottom:96px; transform:translateX(-50%) translateY(10px);
    background:var(--moss-deep); color:var(--cream); font-size:12px; font-weight:600;
    padding:10px 18px; border-radius:100px; opacity:0; pointer-events:none; transition:all .25s ease;
    white-space:nowrap; z-index:50;
  }
  .toast.show{ opacity:1; transform:translateX(-50%) translateY(0); }

  /* Donate modal */
  .modal-overlay{
    position:absolute; inset:0; background:rgba(43,38,32,0.5); display:none;
    align-items:flex-end; justify-content:center; z-index:100;
  }
  .modal-overlay.show{ display:flex; }
  .modal-sheet{
    width:100%; background:var(--cream); border-radius:26px 26px 0 0; padding:22px 20px 28px;
  }
  .modal-sheet .m-title{ font-family:'Fraunces',serif; font-size:20px; font-weight:600; }
  .modal-sheet .m-sub{ font-size:12.5px; color:rgba(43,38,32,0.6); margin-top:4px; margin-bottom:16px; }
  .amt-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:14px; }
  .amt-btn{
    border:1px solid var(--line); background:#fff; padding:14px 0; border-radius:14px;
    font-family:'Fraunces',serif; font-weight:600; font-size:16px; cursor:pointer; color:var(--ink);
  }
  .amt-btn.active{ background:var(--moss-deep); color:var(--cream); border-color:var(--moss-deep); }
  .modal-btn{
    width:100%; border:none; background:var(--gold); color:#fff; padding:14px; border-radius:14px;
    font-weight:700; font-size:14px; cursor:pointer; margin-bottom:8px;
  }
  .modal-cancel{
    width:100%; border:none; background:none; color:rgba(43,38,32,0.5); padding:8px;
    font-weight:600; font-size:12.5px; cursor:pointer;
  }
</style>
</head>
<body>

<div class="device">

  <!-- CATEGORIES -->
  <div class="screen active" id="screen-categories">
    <div class="topbar">
      <div class="topbar-row">
        <div>
          <div class="eyebrow"><?=APP_NAME?></div>
          <h1>Cast your <em>votes</em></h1>
          <div class="sub">Pick a winner in each category. <?=$_SESSION["email"]?></div>
        </div>
        <div class="topbar-actions">
          <button class="votes-pill" id="votes-pill">🎟️ <b id="votes-count">4</b> left</button>
          <button class="donate-btn" id="donate-btn">🎁 Donate</button>
        </div>
      </div>
    </div>
    <div class="scroll" id="category-list"></div>
  </div>

  <!-- NOMINEES -->
  <div class="screen" id="screen-nominees">
    <div class="topbar">
      <div class="back-row" style="padding:0 0 6px;">
        <button class="back-btn" id="back-to-categories">←</button>
        <div class="eyebrow" id="nominee-cat-name">Category</div>
      </div>
      <h1 id="nominee-cat-title">Choose a <em>winner</em></h1>
      <div class="sub" id="nominee-cat-desc">Tap vote next to your pick.</div>
    </div>
    <div class="scroll" id="nominee-list"></div>
  </div>

  <!-- RESULTS -->
  <div class="screen" id="screen-results">
    <div class="topbar">
      <div class="eyebrow">Live standings</div>
      <h1>Current <em>leaders</em></h1>
      <div class="sub">Updates the moment a guest votes.</div>
    </div>
    <div class="scroll" id="results-list"></div>
  </div>

  <!-- GUESTS -->
  <div class="screen" id="screen-guests">
    <div class="topbar">
      <div class="eyebrow">22 invited</div>
      <h1>Who's <em>voted</em></h1>
      <div class="sub">Nudge anyone still on the fence.</div>
    </div>
    <button class="invite-btn" id="invite-btn">Copy invite link</button>
    <div class="scroll" id="guest-list"></div>
  </div>

  <div class="tabbar">
    <button class="tab active" data-screen="categories">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
      <span>Vote</span><div class="dot"></div>
    </button>
    <?php if($_SESSION["email"] == "beedebugger000@gmail.com"): ?>
    <button class="tab" data-screen="results">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l1.5-7.5h15L21 12M3 12v7a1 1 0 001 1h16a1 1 0 001-1v-7M3 12h18"/></svg>
      <span>Results</span><div class="dot"></div>
    </button>
    <button class="tab" data-screen="guests">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
      <span>Guests</span><div class="dot"></div>
    </button>
    <?php endif; ?>
  </div>

  <div class="toast" id="toast"></div>

  <!-- DONATE MODAL -->
  <div class="modal-overlay" id="donate-overlay">
    <div class="modal-sheet">
      <div class="m-title">Chip in for the honeymoon 🎁</div>
      <div class="m-sub">Every gift helps Sarah & James get to Kyoto.</div>
      <div class="amt-grid" id="amt-grid">
        <button class="amt-btn" data-amt="25">$20</button>
        <button class="amt-btn" data-amt="50">$30</button>
        <button class="amt-btn" data-amt="100">$40</button>
      </div>
      <button class="modal-btn" id="confirm-donate">Donate</button>
      <button class="modal-cancel" id="cancel-donate">Not right now</button>
    </div>
  </div>

</div>

<!-- <script src="js/main.js"></script> -->
<script>
const categories = [
  { id:1, icon:"👗", name:"Best Dressed", desc:"Sharpest look on the dance floor" },
  { id:2, icon:"💃", name:"First on the Dance Floor", desc:"Always the first to bust a move" },
  { id:3, icon:"🎤", name:"Best Toast", desc:"Most laughs, most happy tears" },
  { id:4, icon:"🎉", name:"Life of the Party", desc:"Kept the energy up all night" },
];

const people = [
  { id:1, name:"Maya Chen", role:"Maid of Honor" },
  { id:2, name:"David Okafor", role:"Best Man" },
  { id:3, name:"Aanya Patel", role:"Bridesmaid" },
  { id:4, name:"Liam Brooks", role:"Groomsman" },
  { id:5, name:"Priya Raman", role:"Cousin" },
  { id:6, name:"Tom Whitfield", role:"College friend" },
  { id:7, name:"Sofia Marquez", role:"Aunt" },
  { id:8, name:"Noah Bennett", role:"Coworker" },
];

const guestList = [
  {name:"Maya Chen", role:"Maid of Honor", voted:true},
  {name:"David Okafor", role:"Best Man", voted:true},
  {name:"Aanya Patel", role:"Bridesmaid", voted:true},
  {name:"Liam Brooks", role:"Groomsman", voted:true},
  {name:"Priya Raman", role:"Cousin", voted:true},
  {name:"Tom Whitfield", role:"College friend", voted:false},
  {name:"Sofia Marquez", role:"Aunt", voted:false},
  {name:"Noah Bennett", role:"Coworker", voted:false}
];

// votes[categoryId][personId] = count
const votes = {};
categories.forEach(c => { votes[c.id] = {}; people.forEach(p => votes[c.id][p.id] = Math.floor(Math.random()*6)); });

const myVotes = {};        // categoryId -> personId the current user picked
let votesRemaining = categories.length;
let openCategoryId = null;
let donateAmount = 50;

const $ = sel => document.querySelector(sel);
const toastEl = $('#toast');

function initials(name){ return name.split(' ').map(n=>n[0]).join(''); }
function showToast(msg){
  toastEl.textContent = msg;
  toastEl.classList.add('show');
  clearTimeout(showToast._t);
  showToast._t = setTimeout(()=>toastEl.classList.remove('show'), 1400);
}
function getCategory(id){ return categories.find(c=>c.id===id); }
function catTotalVotes(id){ return Object.values(votes[id]).reduce((a,b)=>a+b,0) || 1; }
function updateVotesPill(){ $('#votes-count').textContent = votesRemaining; }

function renderCategories(){
  $('#category-list').innerHTML = categories.map(c => {
    const done = myVotes[c.id] !== undefined;
    const pickedName = done ? people.find(p=>p.id===myVotes[c.id]).name : null;
    return `
    <div class="cat-card" data-id="${c.id}">
      <div class="cat-icon">${c.icon}</div>
      <div class="cat-info">
        <h3>${c.name}</h3>
        <p>${c.desc}</p>
        <div class="cat-status ${done?'done':''}">${done ? '✓ Voted · '+pickedName : 'Not voted yet'}</div>
      </div>
      <div class="chev">›</div>
    </div>`;
  }).join('');
  $('#category-list').querySelectorAll('.cat-card').forEach(row=>{
    row.onclick = () => openCategory(Number(row.dataset.id));
  });
}

function openCategory(id){
  openCategoryId = id;
  const c = getCategory(id);
  $('#nominee-cat-name').textContent = c.icon + ' ' + c.name;
  $('#nominee-cat-title').innerHTML = `Choose a <em>winner</em>`;
  $('#nominee-cat-desc').textContent = c.desc;
  renderNominees();
  switchScreen('nominees');
}

function renderNominees(){
  const c = getCategory(openCategoryId);
  const myPick = myVotes[c.id];
  $('#nominee-list').innerHTML = people.map(p => {
    const isMyPick = myPick === p.id;
    return `
    <div class="nominee-row ${isMyPick?'voted':''}">
      <div class="n-av">${initials(p.name)}</div>
      <div class="n-info">
        <div class="n-name">${p.name}</div>
        <div class="n-role">${p.role}</div>
        <div class="n-votes">♡ ${votes[c.id][p.id]} votes</div>
      </div>
      <button class="n-vote-btn ${isMyPick?'voted':''}" data-pid="${p.id}">${isMyPick ? '✓ Voted' : 'Vote'}</button>
    </div>`;
  }).join('');
  $('#nominee-list').querySelectorAll('.n-vote-btn').forEach(btn=>{
    btn.onclick = () => castVote(Number(btn.dataset.pid));
  });
}

function castVote(personId){
  const catId = openCategoryId;
  const previous = myVotes[catId];
  if(previous === personId) return; // already their pick

  if(previous === undefined && votesRemaining <= 0){
    showToast("You're out of votes");
    return;
  }
  if(previous !== undefined){
    votes[catId][previous]--; // move vote away from old pick
  } else {
    votesRemaining--;
  }
  votes[catId][personId]++;
  myVotes[catId] = personId;

  updateVotesPill();
  renderNominees();
  renderCategories();
  renderResults();
  showToast(`✓ Voted for ${people.find(p=>p.id===personId).name}`);
}

function renderResults(){
  $('#results-list').innerHTML = categories.map(c => {
    const total = catTotalVotes(c.id);
    const sorted = [...people].sort((a,b)=>votes[c.id][b.id]-votes[c.id][a.id]);
    const top3 = sorted.slice(0,3);
    const order3 = [top3[1], top3[0], top3[2]];
    const classes = ['second','first','third'];
    const ranks = ['2nd','1st','3rd'];
    const podium = order3.map((p,i)=> p ? `
      <div class="p-col ${classes[i]}">
        <div class="p-av">${initials(p.name)}</div>
        <div class="p-name">${p.name}</div>
        <div class="p-votes">♡ ${votes[c.id][p.id]}</div>
        <div class="bar"><div class="rank">${ranks[i]}</div></div>
      </div>` : '').join('');
    const rows = sorted.map(p => `
      <div class="result-row">
        <div class="rr-top"><b>${p.name}</b><span>${votes[c.id][p.id]} votes · ${Math.round(votes[c.id][p.id]/total*100)}%</span></div>
        <div class="rr-bar"><div class="rr-fill" style="width:${Math.round(votes[c.id][p.id]/total*100)}%"></div></div>
      </div>`).join('');
    return `
      <div class="results-cat">
        <div class="rc-title">${c.icon} ${c.name}</div>
      </div>
      <div class="podium">${podium}</div>
      ${rows}
      <div class="cat-divider"></div>
    `;
  }).join('');
}

function renderGuests(){
  $('#guest-list').innerHTML = guestList.map(g => `
    <div class="guest-row">
      <div class="g-av">${initials(g.name)}</div>
      <div>
        <div class="g-name">${g.name}</div>
        <div class="g-sub">${g.role}</div>
      </div>
      <div class="g-status ${g.voted ? 'voted' : 'pending'}">${g.voted ? 'Voted' : 'Pending'}</div>
    </div>
  `).join('');
}
$('#invite-btn').onclick = () => showToast('Invite link copied');
$('#back-to-categories').onclick = () => switchScreen('categories');

function switchScreen(name){
  document.querySelectorAll('.screen').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
  $('#screen-'+name).classList.add('active');
  const tab = document.querySelector(`.tab[data-screen="${name}"]`);
  if(tab) tab.classList.add('active');
}
document.querySelectorAll('.tab').forEach(tab=>{
  tab.onclick = () => switchScreen(tab.dataset.screen);
});

/* Donate modal */
$('#donate-btn').onclick = () => $('#donate-overlay').classList.add('show');
$('#cancel-donate').onclick = () => $('#donate-overlay').classList.remove('show');
$('#votes-pill').onclick = () => showToast(`${votesRemaining} of ${categories.length} votes remaining`);
document.querySelectorAll('.amt-btn').forEach(btn=>{
  if(Number(btn.dataset.amt) === donateAmount) btn.classList.add('active');
  btn.onclick = () => {
    document.querySelectorAll('.amt-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    donateAmount = Number(btn.dataset.amt);
  };
});
$('#confirm-donate').onclick = () => {
  $('#donate-overlay').classList.remove('show');
  showToast(`🎁 Thanks for your $${donateAmount} gift!`);
};

renderCategories();
renderResults();
renderGuests();
updateVotesPill();
</script>

</body>
</html>