import React, { useState } from 'react';
import { Mic, Camera } from 'lucide-react';
import { ClayButton, ClayIconButton, ClayChip } from '../components/ClayComponents';
import { useNavigate } from 'react-router-dom';
import { reportApi } from '../api';

const EmergencyHome = () => {
  const [selectedTypes, setSelectedTypes] = useState([]);
  const [loading, setLoading] = useState(false);
  const [status, setStatus] = useState(null); // { type: 'success' | 'error', message: string }
  const [peopleCount, setPeopleCount] = useState(1);
  const navigate = useNavigate();

  const helpTypes = ['Medical', 'Trapped', 'Fire', 'Food', 'Water'];

  // Priority mapping based on option
  const getCalculatedSeverity = (types) => {
    if (types.includes('Fire')) return 'critical';
    if (types.includes('Medical') || types.includes('Trapped')) return 'high';
    if (types.length === 0) return 'medium';
    return 'low'; // Food, Water etc.
  };

  const severity = getCalculatedSeverity(selectedTypes);

  const handleToggleType = (type) => {
    setSelectedTypes(prev => 
      prev.includes(type) ? prev.filter(t => t !== type) : [...prev, type]
    );
  };

  const handleSubmitReport = async () => {
    setLoading(true);
    setStatus(null);

    // Get location if possible
    let location = { lat: null, lng: null };
    try {
      const pos = await new Promise((resolve, reject) => {
        navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 5000 });
      });
      location = { lat: pos.coords.latitude, lng: pos.coords.longitude };
    } catch (err) {
      console.warn('Location access denied');
    }

    const result = await reportApi.submit({
      selected_chips: selectedTypes,
      lat: location.lat,
      lng: location.lng,
      voice_text: '', // Placeholder for now
      people: peopleCount,
      severity: severity
    });

    setLoading(false);
    if (result.success) {
      setStatus({ type: 'success', message: 'Help is on the way!' });
      setSelectedTypes([]);
    } else {
      setStatus({ type: 'error', message: result.error || 'Failed to send request' });
    }
  };

  return (
    <div className="clay-container">
      <h1 className="title-large">RescueRoute AI</h1>
      <p className="subtitle">Emergency Response System</p>

      {status && (
        <div style={{ 
          width: '100%', 
          padding: '16px', 
          borderRadius: '16px', 
          backgroundColor: status.type === 'success' ? 'rgba(5, 150, 105, 0.1)' : 'rgba(155, 28, 28, 0.1)',
          color: status.type === 'success' ? '#059669' : '#9B1C1C',
          textAlign: 'center',
          marginBottom: '24px',
          fontSize: '15px',
          fontWeight: '500'
        }}>
          {status.message}
        </div>
      )}

      <ClayButton 
        isEmergency={true} 
        style={{ marginBottom: '24px' }}
        onClick={handleSubmitReport}
        disabled={loading}
      >
        {loading ? 'Sending...' : 'I Need Help'}
      </ClayButton>

      <p className="body-text">
        Tap once and speak or select the type of help you need.
      </p>

      <div style={{ display: 'flex', gap: '24px', marginBottom: '40px' }}>
        <ClayIconButton onClick={() => console.log('Mic clicked')}>
          <Mic size={24} />
        </ClayIconButton>
        <ClayIconButton onClick={() => console.log('Camera clicked')}>
          <Camera size={24} />
        </ClayIconButton>
      </div>

      <div style={{ 
        display: 'grid', 
        gridTemplateColumns: '1fr 1fr', 
        gap: '16px', 
        width: '100%',
        padding: '0 10px',
        marginBottom: '32px'
      }}>
        {helpTypes.map(type => (
          <ClayChip 
            key={type}
            label={type}
            selected={selectedTypes.includes(type)}
            onClick={() => handleToggleType(type)}
          />
        ))}
      </div>

      <div style={{ width: '100%', padding: '0 10px', marginBottom: '40px' }}>
        <p style={{ fontSize: '14px', fontWeight: '600', marginBottom: '8px', color: 'var(--text-secondary)' }}>
          Calculated Priority
        </p>
        <div style={{ 
          display: 'inline-block',
          padding: '6px 16px',
          borderRadius: '20px',
          fontSize: '12px',
          fontWeight: '700',
          textTransform: 'uppercase',
          backgroundColor: severity === 'critical' ? 'var(--emergency-red)' : 
                           severity === 'high' ? '#D97706' : 
                           severity === 'medium' ? 'var(--text-primary)' : '#059669',
          color: '#fff',
          boxShadow: 'var(--clay-outer)'
        }}>
          {severity}
        </div>
      </div>

      <div style={{ width: '100%', padding: '0 10px', marginBottom: '40px' }}>
        <p style={{ fontSize: '14px', fontWeight: '600', marginBottom: '12px', color: 'var(--text-secondary)' }}>
          People Affected: {peopleCount}
        </p>
        <div style={{ display: 'flex', alignItems: 'center', gap: '20px' }}>
          <ClayIconButton 
            onClick={() => setPeopleCount(Math.max(1, peopleCount - 1))}
            style={{ width: '44px', height: '44px' }}
          >
            -
          </ClayIconButton>
          <span style={{ fontSize: '24px', fontWeight: '700' }}>{peopleCount}</span>
          <ClayIconButton 
            onClick={() => setPeopleCount(peopleCount + 1)}
            style={{ width: '44px', height: '44px' }}
          >
            +
          </ClayIconButton>
        </div>
      </div>

      <div style={{ marginTop: 'auto', paddingTop: '60px', width: '100%', display: 'flex', flexDirection: 'column', gap: '12px' }}>
        <ClayButton 
          onClick={() => navigate('/login')}
          style={{ 
            height: '48px', 
            fontSize: '14px', 
            background: 'transparent',
            boxShadow: 'none',
            color: 'var(--text-secondary)',
            textDecoration: 'underline'
          }}
        >
          Staff / Admin Login
        </ClayButton>
        <ClayButton 
          onClick={() => navigate('/login?role=user')}
          style={{ 
            height: '48px', 
            fontSize: '14px', 
            background: 'transparent',
            boxShadow: 'none',
            color: 'var(--text-secondary)',
            textDecoration: 'underline'
          }}
        >
          User Account Login
        </ClayButton>
      </div>
    </div>
  );
};

export default EmergencyHome;
