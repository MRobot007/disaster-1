import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import EmergencyHome from './pages/EmergencyHome.jsx';
import Login from './pages/Login.jsx';
import AdminDashboard from './pages/AdminDashboard.jsx';
import EvacuatorDashboard from './pages/EvacuatorDashboard.jsx';
import './styles/clay.css';

function App() {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<EmergencyHome />} />
        <Route path="/login" element={<Login />} />
        <Route path="/admin" element={<AdminDashboard />} />
        <Route path="/evacuator" element={<EvacuatorDashboard />} />
      </Routes>
    </Router>
  );
}

export default App;
