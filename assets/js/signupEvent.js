  const pw = document.getElementById('password');
  document.getElementById('toggle-pass').onclick = (e) => {
    const showing = pw.type === 'text';
    pw.type = showing ? 'password' : 'text';
    e.target.textContent = showing ? 'Show' : 'Hide';
  };


  function submit(){
    document.getElementById("signup-form").addEventListener("submit", (e) => {
      e.preventDefault();
      e.target.querySelector('.btn-primary').textContent = 'Creating account…';
    })
  }