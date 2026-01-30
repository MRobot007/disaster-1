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

  // If we are sending a body, stringify it if it's an object
  if (defaultOptions.body && typeof defaultOptions.body === 'object') {
    defaultOptions.body = JSON.stringify(defaultOptions.body);
  }

  // Include credentials (cookies) for session handling
  defaultOptions.credentials = 'include';

  try {
    const response = await fetch(url, defaultOptions);
    const data = await response.json();
    return data;
  } catch (error) {
    console.error(`API Error (${endpoint}):`, error);
    return { success: false, error: 'Network error or invalid response' };
  }
};

export const authApi = {
  login: (email, password, role) => 
    apiFetch('/auth/login.php', {
      method: 'POST',
      body: { email, password, role },
    }),
  checkSession: () => apiFetch('/auth/session.php'),
  logout: () => apiFetch('/auth/logout.php'),
};

export const reportApi = {
  submit: (reportData) => 
    apiFetch('/report.php', {
      method: 'POST',
      body: reportData,
    }),
};

export const adminApi = {
  getEmergencies: () => apiFetch('/admin/emergencies.php'),
  assignEvacuator: (emergencyId, evacuatorId) => 
    apiFetch('/admin/assign_evacuator.php', {
      method: 'POST',
      body: { emergency_id: emergencyId, evacuator_id: evacuatorId },
    }),
};

export const evacuatorApi = {
  getTasks: () => apiFetch('/evacuator/tasks.php'),
  resolveTask: (emergencyId) => 
    apiFetch('/admin/update_status.php', {
      method: 'POST',
      body: { id: emergencyId, status: 'resolved' },
    }),
};
