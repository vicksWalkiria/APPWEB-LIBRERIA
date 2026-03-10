import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 15, // 15 usuarios simultáneos
  duration: '30s',
  thresholds: {
    http_req_duration: ['p(95)<1000'], // hasta 1s aceptable
    checks: ['rate>0.99'],
  },
};

const BASE_URL = 'http://127.0.0.1:8000/';

export default function () {
  const res = http.get(BASE_URL, {
    headers: {
      Accept: 'text/html,application/xhtml+xml',
      'User-Agent': 'k6-load-test',
    },
  });

  check(res, {
    'status 200': (r) => r.status === 200,
    'página contiene listado': (r) => r.body && r.body.includes('partituras'),
  });

  sleep(1);
}
