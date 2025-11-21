import axios from 'axios';

// Create axios instance with default config
const api = axios.create({
  baseURL: 'http://localhost/onlinetransfer/views',
  withCredentials: true, // Important for cookies/session
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest'
  },
  timeout: 10000 // 10 seconds timeout
});

// Request interceptor
api.interceptors.request.use(
  (config) => {
    // Add timestamp to prevent caching
    if (config.method === 'get') {
      config.params = {
        ...config.params,
        _t: new Date().getTime()
      };
    }
    
    // Log the request
    console.log(`[API] ${config.method.toUpperCase()} ${config.url}`, {
      data: config.data,
      params: config.params
    });
    
    return config;
  },
  (error) => {
    console.error('[API] Request error:', error);
    return Promise.reject(error);
  }
);

// Response interceptor for error handling
api.interceptors.response.use(
  (response) => {
    // Log successful responses
    console.log(`[API] ${response.config.method.toUpperCase()} ${response.config.url} - ${response.status}`, {
      data: response.data,
      status: response.status,
      headers: response.headers
    });
    return response;
  },
  (error) => {
    // Log the full error for debugging
    console.error('[API] Response error:', {
      config: error.config,
      response: error.response?.data,
      status: error.response?.status,
      message: error.message
    });

    if (error.response) {
      // Server responded with a status code outside 2xx
      const { status, data } = error.response;
      
      // Handle specific status codes
      switch (status) {
        case 401: // Unauthorized
          // Handle session expiration or invalid credentials
          if (window.location.pathname !== '/login') {
            // Redirect to login if not already there
            window.location.href = '/login?session=expired';
          }
          break;
          
        case 403: // Forbidden
          // Handle insufficient permissions
          if (window.location.pathname !== '/unauthorized') {
            window.location.href = '/unauthorized';
          }
          break;
          
        case 404: // Not Found
          // Handle not found errors
          if (window.location.pathname !== '/not-found') {
            window.location.href = '/not-found';
          }
          break;
          
        case 422: // Validation Error
          // Return the validation errors to the component
          return Promise.reject({
            ...error,
            message: data.message || 'Validation failed',
            errors: data.errors || {}
          });
          
        case 500: // Server Error
          return Promise.reject({
            ...error,
            message: data.message || 'Internal server error. Please try again later.'
          });
      }
      
      // For other errors, include the server's error message if available
      const errorMessage = data?.message || error.message || 'An error occurred';
      return Promise.reject(new Error(errorMessage));
    } else if (error.request) {
      // The request was made but no response was received
      console.error('No response received:', error.request);
      return Promise.reject(new Error('No response from server. Please check your connection.'));
    } else {
      // Something happened in setting up the request
      console.error('Request setup error:', error.message);
      return Promise.reject(new Error('Error setting up request.'));
    }
  }
);

// API methods
export const register = (data) => api.post('/register.php', data);
export const login = (data) => api.post('/login.php', data, { withCredentials: true });
export const logout = () => api.post('/logout.php');
export const sessionCheck = () => api.get('/session_check.php');
export const verifyEmail = (token) => api.get(`/verify.php?token=${token}`);

export const getPlayers = (params) => api.get('/players.php', { params });
export const batchDeletePlayers = (ids) => api.post('/players.php', { ids });

export const getClubs = (params) => api.get('/clubs.php', { params });
export const batchDeleteClubs = (ids) => api.post('/clubs.php', { ids });

export const getTransfers = (params) => api.get('/transfers.php', { params });
export const batchDeleteTransfers = (ids) => api.post('/transfers.php', { ids });

export const pushNotification = (data) => api.post('/notifications.php', data);
export const fetchNotifications = () => api.get('/notifications.php');
export const markNotificationRead = (notif_id) => api.put('/notifications.php', { notif_id });

// Export the configured axios instance
export default api;
