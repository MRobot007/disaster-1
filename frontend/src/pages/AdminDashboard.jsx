import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { ClayButton } from '../components/ClayComponents';
import { MapPin, Users, Clock, AlertTriangle } from 'lucide-react';
import { adminApi } from '../api';

const AdminDashboard = () => {
  const [emergencies, setEmergencies] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    const fetchEmergencies = async () => {
      const result = await adminApi.getEmergencies();
      if (result.success) {
        setEmergencies(result.data || []);
      } else {
        if (result.error === 'Unauthorized') navigate('/login');
        setError(result.error || 'Failed to fetch emergencies');
      }
      setLoading(false);
    };

    fetchEmergencies();
  }, [navigate]);

  return (
    <div className="clay-container">
      <div style={{ width: '100%', display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '32px' }}>
        <h1 className="title-large" style={{ textAlign: 'left', margin: 0, fontSize: '28px' }}>Active Reports</h1>
        <ClayButton 
          onClick={() => navigate('/')}
          style={{ 
            width: 'auto',
            height: '36px',
            padding: '0 16px',
            fontSize: '12px',
            background: 'transparent',
            boxShadow: 'none',
            color: 'var(--text-secondary)'
          }}
        >
          Logout
        </ClayButton>
      </div>

      <div style={{ width: '100%' }}>
        {loading ? (
          <p style={{ textAlign: 'center', color: 'var(--text-secondary)' }}>Loading active reports...</p>
        ) : error ? (
          <div className="clay-slab" style={{ textAlign: 'center', color: 'var(--emergency-red)' }}>
            <AlertTriangle size={32} style={{ marginBottom: '12px' }} />
            <p>{error}</p>
          </div>
        ) : emergencies.length === 0 ? (
          <p style={{ textAlign: 'center', color: 'var(--text-secondary)' }}>No active reports.</p>
        ) : emergencies.map(e => (
          <div key={e.id} className="clay-slab">
            <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '16px' }}>
              <span style={{ 
                fontSize: '12px', 
                fontWeight: '700', 
                color: e.severity === 'high' || e.severity === 'critical' ? 'var(--emergency-red)' : '#D97706',
                textTransform: 'uppercase'
              }}>
                {e.severity} Priority
              </span>
              <div style={{ display: 'flex', alignItems: 'center', gap: '4px', color: 'var(--text-secondary)', fontSize: '12px' }}>
                <Clock size={12} />
                {new Date(e.timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
              </div>
            </div>

            <h2 style={{ fontSize: '20px', fontWeight: '600', marginBottom: '12px' }}>{e.help_type} Assistance</h2>
            
            <div style={{ display: 'flex', gap: '16px', marginBottom: '20px' }}>
              <div style={{ display: 'flex', alignItems: 'center', gap: '6px', color: 'var(--text-secondary)', fontSize: '14px' }}>
                <Users size={16} />
                {e.people} Affected
              </div>
              <div style={{ display: 'flex', alignItems: 'center', gap: '6px', color: 'var(--text-secondary)', fontSize: '14px' }}>
                <MapPin size={16} />
                {e.lat ? `${parseFloat(e.lat).toFixed(3)}, ${parseFloat(e.lng).toFixed(3)}` : 'Unknown Location'}
              </div>
            </div>

            <div style={{ display: 'flex', gap: '12px' }}>
              <ClayButton 
                style={{ height: '44px', fontSize: '14px', flex: 1 }}
                onClick={() => console.log('Assign clicked')}
                disabled={e.status !== 'pending'}
              >
                {e.status === 'pending' ? 'Assign Team' : `Assigned to ${e.evacuator_team || 'Team'}`}
              </ClayButton>
              <ClayButton 
                style={{ height: '44px', fontSize: '14px', flex: 1 }}
                onClick={() => window.open(`https://www.google.com/maps?q=${e.lat},${e.lng}`, '_blank')}
              >
                View Map
              </ClayButton>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

export default AdminDashboard;
