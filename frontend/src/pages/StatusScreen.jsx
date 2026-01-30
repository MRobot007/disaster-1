import React, { useEffect, useState } from 'react';
import { ClayButton } from '../components/ClayComponents';
import { useNavigate } from 'react-router-dom';
import { userApi } from '../api';
import { Clock, CheckCircle, ShieldAlert } from 'lucide-react';

const StatusScreen = () => {
  const [status, setStatus] = useState('loading');
  const navigate = useNavigate();

  useEffect(() => {
    const fetchStatus = async () => {
      const result = await userApi.getStatus();
      if (result.success) {
        setStatus(result.status);
      } else {
        setStatus('not_found');
      }
    };

    fetchStatus();
    const interval = setInterval(fetchStatus, 5000); // Poll every 5 seconds
    return () => clearInterval(interval);
  }, []);

  const getStatusDisplay = () => {
    switch (status) {
      case 'pending':
        return {
          title: 'Request Pending',
          icon: <Clock size={48} color="#D97706" />,
          desc: 'Authorities are reviewing your request. Please stay calm.'
        };
      case 'in_progress':
        return {
          title: 'Responders En Route',
          icon: <ShieldAlert size={48} color="var(--emergency-red)" />,
          desc: 'A team has been assigned and is heading to your location.'
        };
      case 'resolved':
        return {
          title: 'Support Resolved',
          icon: <CheckCircle size={48} color="#059669" />,
          desc: 'Your emergency has been marked as resolved by the team.'
        };
      case 'loading':
        return { title: 'Updating...', icon: null, desc: '' };
      default:
        return { title: 'No active request', icon: null, desc: 'You do not have any active emergency reports.' };
    }
  };

  const { title, icon, desc } = getStatusDisplay();

  return (
    <div className="clay-container">
      <div style={{ marginBottom: '24px', display: 'flex', flexDirection: 'column', alignItems: 'center' }}>
        {icon}
        <h1 className="title-large" style={{ marginTop: '16px', fontSize: '28px' }}>
          {title}
        </h1>
      </div>

      <div className="clay-slab" style={{ textAlign: 'center', marginBottom: '32px' }}>
        <p className="body-text">
          {desc}
        </p>
      </div>

      <ClayButton
        onClick={() => navigate('/user/emergency')}
        style={{
          background: 'transparent',
          color: 'var(--text-secondary)',
          boxShadow: 'none',
          marginBottom: '16px'
        }}
      >
        Back to Emergency Portal
      </ClayButton>
    </div>
  );
};

export default StatusScreen;

