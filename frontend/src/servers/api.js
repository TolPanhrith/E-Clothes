// import axios from "axios";

// // Loads Axios so Vue can send HTTP requests to Laravel.

// const api = axios.create({
//   baseURL: "http://localhost:8000/api",
//   timeout: 10000,
//   withCredentials: true,
//   withXSRFToken: true,
//   // timeout: 10000 → wait maximum 10 seconds for a response.
//   // withCredentials: true → allows browser cookies to be sent/received.
//   // This is important for Sanctum cookie/session authentication.
// });

// let csrfReady = false;
// // false = CSRF cookie has not been requested yet
// // true  = CSRF cookie is ready

// api.interceptors.request.use(async (config) => {
//   // An interceptor runs before every request made with api.

//   const isCsrfRequest = config.url?.includes("/sanctum/csrf-cookie");

//   if (!csrfReady && !isCsrfRequest) {
//     await axios.get("http://localhost:8000/sanctum/csrf-cookie", { withCredentials: true });

//     csrfReady = true;
//   }

//   return config;
// });

// export default api;

import axios from "axios";

const api = axios.create({
  baseURL: "http://localhost:8000/api",
  timeout: 10000,
  withCredentials: true,
  withXSRFToken: true,
});

let csrfReady = false;

async function ensureCsrfCookie() {
  if (csrfReady) {
    return;
  }

  await axios.get("http://localhost:8000/sanctum/csrf-cookie", {
    withCredentials: true,
    withXSRFToken: true,
  });

  csrfReady = true;
}

api.interceptors.request.use(async (config) => {
  const method = config.method?.toLowerCase();

  // GET requests don't need CSRF.
  // POST/PUT/PATCH/DELETE do.
  if (["post", "put", "patch", "delete"].includes(method)) {
    await ensureCsrfCookie();
  }

  return config;
});

export default api;