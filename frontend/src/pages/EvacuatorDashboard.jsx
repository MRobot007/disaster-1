import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { ClayButton } from '../components/ClayComponents';
import { Navigation, CheckCircle, MapPin, AlertTriangle } from 'lucide-react';
import { evacuatorApi } from '../api';

const EvacuatorDashboard = () => {
  const [tasks, setTasks] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const navigate = useNavigate();

  useEffect(() => {
    const fetchTasks = async () => {
      const result = await evacuatorApi.getTasks();
      if (result.success) {
        setTasks(result.data || []);
      } else {
        if (result.error === 'Unauthorized') navigate('/login');
        setError(result.error || 'Failed to fetch tasks');
      }
      setLoading(false);
    };

    fetchTasks();
  }, [navigate]);

  const handleResolve = async (taskId) => {
    if (!confirm('Are you sure you want to mark this task as resolved?')) return;
    
    const result = await evacuatorApi.resolveTask(taskId);
    if (result.success) {
      setTasks(prev => prev.filter(t => t.id !== taskId));
      alert('Task resolved successfully!');
    } else {
      alert(result.error || 'Failed to resolve task');
    }
  };

  return (
    <div className="clay-container">
      <div style={{ width: '100%', display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '32px' }}>
        <h1 className="title-large" style={{ textAlign: 'left', margin: 0, fontSize: '28px' }}>Active Dispatch</h1>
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
          <p style={{ textAlign: 'center', color: 'var(--text-secondary)' }}>Loading your tasks...</p>
        ) : error ? (
          <div className="clay-slab" style={{ textAlign: 'center', color: 'var(--emergency-red)' }}>
            <AlertTriangle size={32} style={{ marginBottom: '12px' }} />
            <p>{error}</p>
          </div>
        ) : tasks.length === 0 ? (
          <p style={{ textAlign: 'center', color: 'var(--text-secondary)' }}>No active tasks assigned.</p>
        ) : tasks.map(task => (
          <div key={task.id} className="clay-slab">
            <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '16px' }}>
              <span style={{ 
                fontSize: '12px', 
                fontWeight: '700', 
                color: task.severity === 'high' || task.severity === 'critical' ? 'var(--emergency-red)' : '#D97706',
                textTransform: 'uppercase'
              }}>
                {task.severity} Priority
              </span>
              <span style={{ fontSize: '12px', color: 'var(--text-secondary)' }}>ID: #{task.id}</span>
            </div>

            <h2 style={{ fontSize: '20px', fontWeight: '600', marginBottom: '8px' }}>{task.help_type} Rescue</h2>
            <p style={{ fontSize: '14px', color: 'var(--text-secondary)', marginBottom: '20px', lineHeight: '1.5' }}>
              {task.voice_text || 'No additional details provided.'}
            </p>

            <div style={{ 
              display: 'flex', 
              alignItems: 'center', 
              gap: '8px', 
              color: 'var(--text-primary)', 
              fontSize: '14px',
              marginBottom: '24px',
              padding: '12px',
              backgroundColor: 'rgba(0,0,0,0.03)',
              borderRadius: '12px'
            }}>
              <MapPin size={18} />
              <span style={{ fontWeight: '600' }}>{task.lat ? `${parseFloat(task.lat).toFixed(4)}, ${parseFloat(task.lng).toFixed(4)}` : 'Location Unavailable'}</span>
            </div>

            <div style={{ display: 'flex', flexDirection: 'column', gap: '12px' }}>
              <ClayButton 
                onClick={() => window.open(`https://www.google.com/maps/dir/?api=1&destination=${task.lat},${task.lng}`, '_blank')}
                style={{ justifyContent: 'center' }}
              >
                <Navigation size={20} style={{ marginRight: '10px' }} />
                Start Navigation
              </ClayButton>
              <ClayButton 
                isSuccess={true}
                onClick={() => handleResolve(task.id)}
              >
                <CheckCircle size={20} style={{ marginRight: '10px' }} />
                Mark as Resolved
              </ClayButton>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
};

export default EvacuatorDashboard;
