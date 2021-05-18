import axios from 'axios';
import dotenv from 'dotenv';

dotenv.config();

function AxiosInstanceAuth(authKey) {
    return axios.create({
        baseURL: process.env.REACT_APP_API_URL,
        timeout: 10000,
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            Authorization: `Bearer ${authKey}`,
        },
    });
}

export function AxiosInstance() {
    return axios.create({
        baseURL: process.env.REACT_APP_API_URL,
        timeout: 10000,
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    });
}

export default AxiosInstanceAuth;
