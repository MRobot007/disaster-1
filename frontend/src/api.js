/**
 * API Utility for RescueRoute AI
 * Handles requests to the PHP backend
 */

const API_BASE = '/api';

export const apiFetch = async (endpoint, options = {}) => {
  const url = `${API_BASE}${endpoint}`;

  const defaultOptions = {
    headers: {
      'Content-Type': 'application/json',
    },
    ...options,
  };

  if (defaultOptions.body && typeof defaultOptions.body === 'object') {
    defaultOptions.body = JSON.stringify(defaultOptions.body);
  }

  // Include credentials for PHP session cookies
  defaultOptions.credentials = 'include';

  try {
    const response = await fetch(url, defaultOptions);

    // Check if response is JSON
    const contentType = response.headers.get('content-type');
    if (contentType && contentType.includes('application/json')) {
      return await response.json();
    }

    if (!response.ok) {
      return { success: false, error: 'The server is currently unavailable. Please try again soon.' };
    }

    return { success: true };
  } catch (error) {
    console.error(`API Error (${endpoint}):`, error);
    return { success: false, error: 'Connection failed. Please check your internet and try again.' };
  }
};

export const authApi = {
  login: (identifier, password, role) => {
    let body = { password };
    if (role === 'admin') body.admin_id = identifier;
    else if (role === 'evacuator') body.team_name = identifier;
    else body.email = identifier;

    return apiFetch(`/${role}/login.php`, {
      method: 'POST',
      body: body,
    });
  },
  signup: (name, email, password) =>
    apiFetch('/user/signup.php', {
      method: 'POST',
      body: { name, email, password },
    }),
  checkSession: () => apiFetch('/auth/session.php'),
  logout: () => apiFetch('/auth/logout.php'),
};

export const userApi = {
  submitReport: (reportData) =>
    apiFetch('/user/report.php', {
      method: 'POST',
      body: reportData,
    }),
  getStatus: () => apiFetch('/user/status.php'),
};

export const adminApi = {
  getEmergencies: () => apiFetch('/admin/emergencies.php'),
  assignAuto: () =>
    apiFetch('/admin/assign_auto.php', {
      method: 'POST',
    }),
  assignManual: (emergencyId, evacuatorId) =>
    apiFetch('/admin/assign.php', {
      method: 'POST',
      body: { emergency_id: emergencyId, evacuator_id: evacuatorId },
    }),
  updateStatus: (id, status) =>
    apiFetch('/admin/update_status.php', {
      method: 'POST',
      body: { id, status },
    }),
};

export const evacuatorApi = {
  getTask: () => apiFetch('/evacuator/task.php'),
  completeTask: (emergencyId) =>
    apiFetch('/evacuator/complete.php', {
      method: 'POST',
      body: { id: emergencyId },
    }),
};

