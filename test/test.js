import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  // 1. Target VUs: Simulasi 50 pengguna bersamaan
  vus: 50, 
  
  // 2. Durasi: 30 detik
  duration: '30s', 
  
  // 3. Ambang Batas: 95% request harus di bawah 2 detik (2000ms)
  thresholds: {
    http_req_duration: ['p(95)<2000'], 
    http_req_failed: ['rate<0.01'], // Error harus di bawah 1%
  },
};

export default function () {
  // --- TEST 1: Halaman Home (GET) ---
  const resHome = http.get('http://localhost/PHPMVC/public/home');
  
  check(resHome, {
    'Home status is 200': (r) => r.status === 200,
  });

  // --- TEST 2: Proses Login (POST) ---
  // URL untuk login biasanya ada di method 'proses' pada controller Login
  const loginUrl = 'http://localhost/PHPMVC/public/login/proses';
  
  // Data dummy untuk login (Payload)
  const payload = {
    username: 'admin',
    password: '12345', // Pakai password magic/dev biar pasti berhasil
  };

  const resLogin = http.post(loginUrl, payload);

  check(resLogin, {
    // Biasanya kalau login berhasil server merespon 200 (OK) setelah redirect
    'Login status is 200': (r) => r.status === 200,
  });

  // Jeda 1 detik sebelum user virtual mengulang proses
  sleep(1);
}