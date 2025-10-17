// Simulasi Database dengan Local Storage dan Custom ID
let currentUser = null;
let sortOrder = {};
let pendapatanChart = null;
let barangChart = null;

// Initialize data from localStorage or use defaults
let users = JSON.parse(localStorage.getItem('users')) || [
    { id: 1, username: 'admin', password: hashPassword('admin123') }
];

// Simple hash function for demo
function hashPassword(password) {
    let hash = 0;
    for (let i = 0; i < password.length; i++) {
        const char = password.charCodeAt(i);
        hash = ((hash << 5) - hash) + char;
        hash = hash & hash;
    }
    return hash.toString();
}

// Save data to localStorage
function saveData() {
    localStorage.setItem('users', JSON.stringify(users));
    localStorage.setItem('barang', JSON.stringify(barang));
    localStorage.setItem('pembeli', JSON.stringify(pembeli));
    localStorage.setItem('transaksi', JSON.stringify(transaksi));
}

// Page navigation
function showPage(pageName) {
    document.querySelectorAll('.page').forEach(page => page.classList.add('hidden'));
    document.getElementById(pageName + 'Page').classList.remove('hidden');
    
    // Hide sidebar on mobile after navigation
    if (window.innerWidth <= 768) {
        document.getElementById('sidebar').classList.remove('sidebar-active');
    }
    
    // Update active nav link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('bg-peach', 'font-bold');
    });
    document.querySelector(`a[onclick*="showPage('${pageName}')"]`).classList.add('bg-peach', 'font-bold');
    
    // Load page data
    switch(pageName) {
        case 'dashboard':
            loadDashboard();
            break;
        case 'barang':
            loadBarang();
            break;
        case 'pembeli':
            loadPembeli();
            break;
        case 'transaksi':
            loadTransaksi();
            break;
    }
}

// Mobile menu toggle
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('sidebar-active');
});

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    
    if (window.innerWidth <= 768 && 
        !sidebar.contains(e.target) && 
        !mobileBtn.contains(e.target) && 
        sidebar.classList.contains('sidebar-active')) {
        sidebar.classList.remove('sidebar-active');
    }
});

// Initialize app
document.addEventListener('DOMContentLoaded', function() {
    // Set today's date as default for filters
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('filterTanggalDari').value = today;
    document.getElementById('filterTanggalSampai').value = today;
    
    // Save initial data to localStorage if not exists
    if (!localStorage.getItem('barang')) {
        saveData();
    }
});