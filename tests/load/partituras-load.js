import http from 'k6/http';
import { check, sleep } from 'k6';

// Configura estas variables antes de ejecutar
const BASE_URL = __ENV.BASE_URL || 'http://localhost:8000';
const TOKEN = __ENV.TOKEN || 'PEGA_AQUI_TU_TOKEN_SANCTUM';

export const options = {
    vus: Number(__ENV.VUS || 30),
    duration: __ENV.DURATION || '1m',
};

export default function () {
    const res = http.get(`${BASE_URL}/api/partituras`, {
        headers: {
            Authorization: `Bearer ${TOKEN}`,
            Accept: 'application/json',
        },
    });

    check(res, {
        'status 200': (r) => r.status === 200,
        'p95 < 500ms': (r) => r.timings.duration < 500,
    });

    sleep(1);
}
