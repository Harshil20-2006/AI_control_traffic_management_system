// In-memory storage for cameras (no backend yet)
let cameras = JSON.parse(localStorage.getItem('cameras')) || [];

const grid = document.getElementById('camera-grid');
const cameraList = document.getElementById('camera-list');
const logContainer = document.getElementById('log');

function log(message, type = 'info') {
  const div = document.createElement('div');
  div.textContent = `[${new Date().toLocaleTimeString()}] ${message}`;
  if (type === 'error') div.style.color = '#f87171';
  logContainer.appendChild(div);
  logContainer.scrollTop = logContainer.scrollHeight;
}

function saveCameras() {
  localStorage.setItem('cameras', JSON.stringify(cameras));
}

function renderList() {
  cameraList.innerHTML = '';
  const tpl = document.getElementById('list-item');

  cameras.forEach((cam, index) => {
    const clone = tpl.content.cloneNode(true);
    clone.querySelector('.cam-name').textContent = cam.name;

    clone.querySelector('.view-btn').onclick = () => showCamera(cam, index);
    clone.querySelector('.edit-btn').onclick = () => editCamera(index);
    clone.querySelector('.delete-btn').onclick = () => {
      if (confirm('Delete this camera?')) {
        cameras.splice(index, 1);
        saveCameras();
        renderList();
        log('Camera deleted');
      }
    };

    cameraList.appendChild(clone);
  });
}

function showCamera(cam, index) {
  // Prevent duplicate
  if (document.querySelector(`.camera-card[data-url="${cam.url}"]`)) {
    log(`Camera "${cam.name}" is already shown`);
    return;
  }

  const tpl = document.getElementById('grid-card');
  const clone = tpl.content.cloneNode(true);
  const card = clone.querySelector('.camera-card');
  card.dataset.url = cam.url;

  const img = clone.querySelector('.stream');
  const errorOverlay = clone.querySelector('.error-overlay');
  clone.querySelector('.camera-title').textContent = cam.name;

  img.src = cam.url;

  // Timeout for connection failure
  let timeout = setTimeout(() => {
    card.classList.add('error');
    log(`Cannot connect to ${cam.name} (${cam.url})`, 'error');
  }, 6000);

  img.onload = () => {
    clearTimeout(timeout);
    card.classList.remove('error');
    log(`Stream connected → ${cam.name}`);
  };

 let hasLoggedError = false;
img.onerror = () => {
  clearTimeout(timeout);
  card.classList.add('error');
  if (!hasLoggedError) {
    log(`Stream failed: ${cam.name} (${cam.url})`, 'error');
    hasLoggedError = true;
  }
};

  // Full screen
  clone.querySelector('.fullscreen-btn').onclick = () => {
    const win = window.open('', '_blank');
    win.document.write(`<body style="margin:0;background:#000"><img src="${cam.url}" style="width:100vw;height:100vh;object-fit:cover;"></body>`);
  };

  grid.appendChild(clone);
}

function addCamera() {
  const name = document.getElementById('cam-name').value.trim();
  const url = document.getElementById('cam-url').value.trim();

  if (!name || !url) {
    alert('Please enter both name and URL');
    return;
  }

  cameras.push({ name, url });
  saveCameras();
  renderList();

  log(`Added camera: ${name}`);
  document.getElementById('cam-name').value = '';
  document.getElementById('cam-url').value = '';
}

function editCamera(index) {
  const cam = cameras[index];
  const newName = prompt('New name:', cam.name);
  if (newName === null) return;

  const newUrl = prompt('New URL:', cam.url);
  if (newUrl === null) return;

  cameras[index] = { name: newName.trim(), url: newUrl.trim() };
  saveCameras();
  renderList();
  log('Camera updated');
}

// Mode switching (visual only for now)
document.querySelectorAll('.mode-buttons button').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.mode-buttons button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    log(`Switched to ${btn.dataset.mode} mode`);
  });
});

// Init
if (!localStorage.getItem('loggedIn')) {
  window.location.href = 'index.html';
}

renderList();
log('Dashboard ready. Add cameras using IP Webcam MJPEG URLs[](http://IP:8080/video)');

function startLaptopCam() {
  navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => {
      const video = document.createElement('video');
      video.srcObject = stream;
      video.autoplay = true;
      video.style.width = '100%';
      video.style.height = '100%';

      const card = document.createElement('div');
      card.className = 'camera-card';
      card.appendChild(video);
      card.innerHTML += '<div class="camera-footer"><span>My Laptop Cam</span></div>';

      document.getElementById('camera-grid').appendChild(card);
      log('Laptop camera started');
    })
    .catch(err => {
      log('Camera access denied: ' + err.message, 'error');
      alert('Allow camera access in browser');
    });
}