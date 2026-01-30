import React from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import EmergencyScreen from './pages/EmergencyScreen.jsx';
import Login from './pages/Login.jsx';
import AdminDashboard from './pages/AdminDashboard.jsx';
import EvacuatorDashboard from './pages/EvacuatorDashboard.jsx';
import StatusScreen from './pages/StatusScreen.jsx';
import Signup from './pages/Signup.jsx';
import ProtectedRoute from './components/ProtectedRoute.jsx';
import RoleSelection from './pages/RoleSelection.jsx';
import './styles/clay.css';


function App() {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<RoleSelection />} />

        {/* User Routes */}
        <Route path="/user/login" element={<Login forcedRole="user" />} />
        <Route path="/user/signup" element={<Signup />} />
        <Route
          path="/user/emergency"

          element={
            <ProtectedRoute allowedRole="user">
              <EmergencyScreen />
            </ProtectedRoute>
          }
        />
        <Route
          path="/user/status"
          element={
            <ProtectedRoute allowedRole="user">
              <StatusScreen />
            </ProtectedRoute>
          }
        />

        {/* Admin Routes */}
        <Route path="/admin/login" element={<Login forcedRole="admin" />} />
        <Route
          path="/admin"
          element={<Navigate to="/admin/dashboard" replace />}
        />
        <Route
          path="/admin/dashboard"
          element={
            <ProtectedRoute allowedRole="admin">
              <AdminDashboard />
            </ProtectedRoute>
          }
        />

        {/* Evacuator Routes */}
        <Route path="/evacuator/login" element={<Login forcedRole="evacuator" />} />
        <Route
          path="/evacuator"
          element={<Navigate to="/evacuator/tasks" replace />}
        />
        <Route
          path="/evacuator/tasks"
          element={
            <ProtectedRoute allowedRole="evacuator">
              <EvacuatorDashboard />
            </ProtectedRoute>
          }
        />

        {/* Catch all - redirect to user login */}
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </Router>
  );
}

export default App;
