function navigate(screen, el) {

  document.querySelectorAll(".nav-link").forEach(n => n.classList.remove("active"));
  el.classList.add("active");

  document.getElementById("screen").style.opacity = "0";

  setTimeout(() => {
    loadScreen(screen);
    document.getElementById("screen").style.opacity = "1";
  }, 200);
}



function loadScreen(name) {
  console.log("Screen loaded:", name);

  fetch(`screens/${name}.html?v=` + Date.now()) // prevent cache
    .then(res => res.text())
    .then(html => {
      document.getElementById("screen").innerHTML = html;

      if (name === "pooja") {
        console.log("Calling loadPoojas()");
        loadPoojas();
      }

      if (name === "notice") {
        console.log("Calling loadNotices()");
        loadNotices();
      }

      // Apply language after loading screen
      const savedLang = localStorage.getItem("lang") || "en";
      applyLang(savedLang);
    });
}


let mantraIndex = 0;

window.onload = () => {
  const mantras = document.querySelectorAll("#mantra .lang");
  let i = 0;

  const interval = setInterval(() => {
    mantras.forEach(m => m.classList.remove("active"));
    mantras[i].classList.add("active");
    i++;

    if (i === mantras.length) {
      clearInterval(interval);

      setTimeout(() => {
        const splash = document.getElementById("splash");
        splash.style.transition = "opacity 0.5s ease";
        splash.style.opacity = "0";

        setTimeout(() => {
          splash.style.display = "none";
          loadScreen("home");
        }, 500);
      }, 300);
    }
  }, 1000); // 🔥 1 second per language
};


const LANG = {
  en: {
    welcome: "🕉 Om Namah Shivaya<br>Welcome to Suttrumpuram Mahadeva Temple",
    darshan: "🟢 Darshan Open<br>5:30 AM – 12:00 PM<br>5:00 PM – 8:30 PM",
    festival: "📅 Upcoming Festival<br>Maha Shivaratri",
    pooja_title: "🔔 Pooja & Seva",
    notice_title: "📢 Announcements",
    donate_title: "💖 Support the Temple",
    donate_msg: "Your contribution helps temple activities",
    map_title: "📍 Temple Location",
    map_btn: "Open in Google Maps"
  },

  ta: {
    welcome: "🕉 ஓம் நம சிவாய<br>சுற்றும்புரம் மகாதேவர் கோவில்",
    darshan: "🟢 தரிசனம் திறந்துள்ளது<br>5:30 AM – 12:00 PM<br>5:00 PM – 8:30 PM",
    festival: "📅 வரவிருக்கும் திருவிழா<br>மகா சிவராத்திரி",
    pooja_title: "🔔 பூஜை மற்றும் சேவை",
    notice_title: "📢 அறிவிப்புகள்",
    donate_title: "💖 கோவிலுக்கு ஆதரவு",
    donate_msg: "உங்கள் நன்கொடை கோவில் பணிகளுக்கு உதவும்",
    map_title: "📍 கோவில் இருப்பிடம்",
    map_btn: "Google Maps-ல் திறக்கவும்"
  },

  ml: {
    welcome: "🕉 ഓം നമഃ ശിവായ<br>സുത്രുംപുരം മഹാദേവ ക്ഷേത്രം",
    darshan: "🟢 ദർശനം തുറന്നിരിക്കുന്നു<br>5:30 AM – 12:00 PM<br>5:00 PM – 8:30 PM",
    festival: "📅 വരാനിരിക്കുന്ന ഉത്സവം<br>മഹാ ശിവരാത്രി",
    pooja_title: "🔔 പൂജയും സേവയും",
    notice_title: "📢 അറിയിപ്പുകൾ",
    donate_title: "💖 ക്ഷേത്രത്തിന് പിന്തുണ",
    donate_msg: "നിങ്ങളുടെ സംഭാവന ക്ഷേത്ര പ്രവർത്തനങ്ങൾക്ക് സഹായിക്കുന്നു",
    map_title: "📍 ക്ഷേത്ര സ്ഥലം",
    map_btn: "Google Maps തുറക്കുക"
  }
};


function applyLang(lang) {
  localStorage.setItem("lang", lang);

  document.querySelectorAll("[data-i18n]").forEach(el => {
    const key = el.getAttribute("data-i18n");
    if (LANG[lang][key]) {
      el.innerHTML = LANG[lang][key];
    }
  });
}


function loadPoojas() {
fetch("/api/pooja.php")
    .then(res => res.json())
    .then(data => {
      console.log("API Data:", data);

      const container = document.getElementById("poojaList");
      if (!container) return;

      let html = "";

      data.forEach(p => {
       html += `
  <div class="col-12">
    <div class="card card-temple p-3">
      <h5>${p.name}</h5>
      <p class="mb-1">🕒 ${p.time}</p>
      <p class="mb-0">💰 ₹${p.amount}</p>
    </div>
  </div>
`;

      });

      container.innerHTML = html || "<p>No poojas added yet</p>";
    })
    .catch(err => console.error("Fetch error:", err));
}
function loadNotices() {
  fetch("/api/notice.php")
    .then(res => res.json())
    .then(data => {

      console.log("Notice API:", data);

      const container = document.getElementById("noticeList");
      if (!container) return;

      let html = "";

      data.forEach(n => {
        html += `
          <div class="col-12">
            <div class="card card-temple p-3 notice-glow">
              <h5>📢 Announcement</h5>
              <p>${n.message}</p>
              <small class="text-muted">
                📅 ${formatDate(n.created_at)}
              </small>
            </div>
          </div>
        `;
      });

      container.innerHTML = html || "<p>No notices available</p>";
    })
    .catch(err => console.error("Notice fetch error:", err));
}
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleString("en-IN", {
    day: "2-digit",
    month: "short",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit"
  });
}

function testNotification() {
  if (!("Notification" in window)) {
    alert("Browser does not support notifications");
    return;
  }

  if (Notification.permission === "granted") {
    showNotification();
  } else if (Notification.permission !== "denied") {
    Notification.requestPermission().then(permission => {
      if (permission === "granted") {
        showNotification();
      }
    });
  }
}

function showNotification() {
  new Notification("🕉 Suttrumpuram Temple", {
    body: "Evening Darshan starts at 5:00 PM 🔔",
    icon: "images/shivaji.jpg"
  });
}
window.addEventListener("load", () => {

  const splash = document.getElementById("splash");
  const bell = document.getElementById("bellSound");

  setTimeout(() => {
    bell.play();
  }, 500);

  setTimeout(() => {
    splash.style.opacity = "0";
    splash.style.transition = "opacity 1s ease";
    setTimeout(() => splash.remove(), 1000);
  }, 3000);
});
