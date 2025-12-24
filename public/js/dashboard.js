// Konfigurasi Firebase sama dengan ESP32
const firebaseConfig = {
    apiKey: "AIzaSyD4vDGFIRvePZJmPiUT81U_R1GJA4XjWfY",
    databaseURL:
        "https://pirdasdemo-default-rtdb.asia-southeast1.firebasedatabase.app",
    projectId: "pirdasdemo",
};

firebase.initializeApp(firebaseConfig);
const db = firebase.database();

// Referensi ke node-node di Realtime Database
const lockRef = db.ref("/sentryHelmet/status/lock");
const helmetRef = db.ref("/sentryHelmet/status/helmetWorn");
const tempRef = db.ref("/sentryHelmet/sensor/temperature");
const humRef = db.ref("/sentryHelmet/sensor/humidity");
const accRef = db.ref("/sentryHelmet/accident/detected");
const latRef = db.ref("/sentryHelmet/gps/latitude");
const lngRef = db.ref("/sentryHelmet/gps/longitude");

// State untuk map OpenStreetMap (Leaflet)
let map;
let marker;
let hasMapInitialized = false;
let tempHumidityChart;
const MAX_POINTS = 50;

function initOrUpdateMap(lat, lng) {
    if (!lat || !lng) return;

    const center = [lat, lng];

    if (!hasMapInitialized) {
        map = L.map("map").setView(center, 16);

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: "© OpenStreetMap contributors",
        }).addTo(map);

        marker = L.marker(center)
            .addTo(map)
            .bindPopup("Sentry Helmet posisi saat ini")
            .openPopup();

        hasMapInitialized = true;
    } else {
        marker.setLatLng(center);
        map.setView(center);
    }
}

// Listener realtime untuk setiap node

lockRef.on("value", (snap) => {
    const v = snap.val();
    const text = document.getElementById("lockStatus");
    const badge = document.getElementById("lockBadge");
    if (v === "UNLOCKED") {
        text.textContent = "UNLOCKED";
        badge.textContent = "UNLOCKED";
        badge.className = "status-badge status-unlocked";
    } else {
        text.textContent = "LOCKED";
        badge.textContent = "LOCKED";
        badge.className = "status-badge status-locked";
    }
});

helmetRef.on("value", (snap) => {
    const v = !!snap.val();
    const value = document.getElementById("helmetStatus");
    const badge = document.getElementById("helmetBadge");
    const ind = document.getElementById("helmetIndicator");
    const text = document.getElementById("helmetText");
    if (v) {
        value.textContent = "WORN";
        badge.textContent = "WORN";
        badge.className = "status-badge status-active";
        ind.className = "status-indicator status-online";
        text.textContent = "Helmet is being worn";
    } else {
        value.textContent = "NOT WORN";
        badge.textContent = "NOT WORN";
        badge.className = "status-badge status-inactive";
        ind.className = "status-indicator status-offline";
        text.textContent = "No helmet detected";
    }
});

tempRef.on("value", (snap) => {
    const v = snap.val();
    if (v !== null) {
        const tempNumber = Number(v);
        document.getElementById("temperature").textContent =
            tempNumber.toFixed(1);
        document.getElementById("tempInfo").textContent = "Current temperature";
        showTempWarning(tempNumber);
    }
});

humRef.on("value", (snap) => {
    const v = snap.val();
    if (v !== null) {
        document.getElementById("humidity").textContent = Number(v).toFixed(1);
        document.getElementById("humidityInfo").textContent =
            "Current humidity";
    }
});

accRef.on("value", (snap) => {
    const v = !!snap.val();
    const status = document.getElementById("accidentStatus");
    const badge = document.getElementById("accidentBadge");
    const info = document.getElementById("accidentInfo");
    if (v) {
        status.textContent = "ACCIDENT!";
        badge.textContent = "ACCIDENT DETECTED";
        badge.className = "status-badge status-inactive";
        info.textContent = "⚠️ High impact detected!";
        showAlert("ACCIDENT DETECTED! Check the rider immediately!", "error");
    } else {
        status.textContent = "SAFE";
        badge.textContent = "SAFE";
        badge.className = "status-badge status-active";
        info.textContent = "No accident detected";
    }
});

latRef.on("value", (snap) => {
    const v = snap.val();
    if (v !== null) {
        const lat = Number(v);
        document.getElementById("latitude").textContent = lat.toFixed(6);

        const lngText = document.getElementById("longitude").textContent;
        const lng = parseFloat(lngText);
        if (!isNaN(lng)) {
            initOrUpdateMap(lat, lng);
        }
    }
});

lngRef.on("value", (snap) => {
    const v = snap.val();
    if (v !== null) {
        const lng = Number(v);
        document.getElementById("longitude").textContent = lng.toFixed(6);

        const latText = document.getElementById("latitude").textContent;
        const lat = parseFloat(latText);
        if (!isNaN(lat)) {
            initOrUpdateMap(lat, lng);
        }
    }
});

// Fungsi yang dipanggil dari tombol HTML
function sendCommand(cmd) {
    lockRef
        .set(cmd)
        .then(() => showAlert("Command sent: " + cmd, "success"))
        .catch((err) => showAlert("Error: " + err.message, "error"));
}

// Notifikasi kecil di atas dashboard
function showAlert(msg, type) {
    const el = document.getElementById("alert");
    el.textContent = msg;
    el.className = "alert alert-" + type;
    setTimeout(() => {
        el.className = "alert";
    }, 3000);
}
// Inisialisasi chart suhu & kelembapan
function initTempHumidityChart() {
    const ctx = document.getElementById("tempHumidityChart");
    if (!ctx) return;

    tempHumidityChart = new Chart(ctx, {
        type: "line",
        data: {
            labels: [], // waktu
            datasets: [
                {
                    label: "Suhu (°C)",
                    data: [],
                    borderColor: "rgba(255, 99, 132, 1)",
                    backgroundColor: "rgba(255, 99, 132, 0.2)",
                    tension: 0.3,
                    yAxisID: "y",
                },
                {
                    label: "Kelembapan (%)",
                    data: [],
                    borderColor: "rgba(54, 162, 235, 1)",
                    backgroundColor: "rgba(54, 162, 235, 0.2)",
                    tension: 0.3,
                    yAxisID: "y1",
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: "index",
                intersect: false,
            },
            stacked: false,
            scales: {
                x: {
                    ticks: { autoSkip: true, maxTicksLimit: 6 },
                },
                y: {
                    type: "linear",
                    position: "left",
                    title: { display: true, text: "Suhu (°C)" },
                },
                y1: {
                    type: "linear",
                    position: "right",
                    grid: { drawOnChartArea: false },
                    title: { display: true, text: "Kelembapan (%)" },
                },
            },
        },
    });
}
//helper to add data point to chart
function setTempHumidityData(labels, temps, hums) {
    if (!tempHumidityChart) return;

    tempHumidityChart.data.labels = labels;
    tempHumidityChart.data.datasets[0].data = temps;
    tempHumidityChart.data.datasets[1].data = hums;

    tempHumidityChart.update();
}

//load data chart dari server
async function loadChartData() {
    try {
        const response = await fetch("/chart-data");
        if (!response.ok) {
            throw new Error("HTTP " + response.status);
        }

        const data = await response.json();
        setTempHumidityData(data.labels, data.temperature, data.humidity);
    } catch (e) {
        console.error("Gagal load chart data", e);
    }
}

//buat chart setelah elemen
document.addEventListener("DOMContentLoaded", () => {
    initTempHumidityChart();
    loadChartData();
    setInterval(loadChartData, 10000);
});
//fungsi untuk menampilkan peringatan suhu tinggi
function showTempWarning(temp) {
    const alertBox = document.getElementById("alert");

    if (!alertBox) return;

    if (temp > 30) {
        alertBox.classList.remove("alert-error");
        alertBox.classList.add("alert-success");
        alertBox.innerText =
            "Suhu di dalam helm sudah di atas 30°C, kepala bisa mulai terasa tidak nyaman. Disarankan berhenti sejenak dan dinginkan kepala terlebih dahulu.";
        alertBox.style.display = "block";
    } else {
        alertBox.style.display = "none";
    }
}
