import React, { useState } from 'react';
import { Mic, Camera } from 'lucide-react';
import { ClayButton, ClayIconButton, ClayChip } from '../components/ClayComponents';
import { useNavigate } from 'react-router-dom';
import { reportApi, authApi } from '../api';

const EmergencyScreen = () => {
    const [selectedTypes, setSelectedTypes] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const navigate = useNavigate();

    const helpTypes = ['Medical', 'Trapped', 'Fire', 'Food', 'Water'];

    // Priority mapping (still needed for backend, but hidden from user)
    const getCalculatedSeverity = (types) => {
        if (types.includes('Fire')) return 'critical';
        if (types.includes('Medical') || types.includes('Trapped')) return 'high';
        if (types.length === 0) return 'medium';
        return 'low';
    };

    const handleToggleType = (type) => {
        setSelectedTypes(prev =>
            prev.includes(type) ? prev.filter(t => t !== type) : [...prev, type]
        );
    };

    const handleSubmitReport = async () => {
        setLoading(true);
        setError(null);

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

        const severity = getCalculatedSeverity(selectedTypes);

        const result = await reportApi.submit({
            selected_chips: selectedTypes,
            lat: location.lat,
            lng: location.lng,
            voice_text: '',
            people: 1, // Defaulting to 1 as UI is removed
            severity: severity
        });

        setLoading(false);
        if (result.success) {
            navigate('/user/status');
        } else {
            setError(result.error || 'Failed to send request');
        }
    };

    return (
        <div className="clay-container">
            <h1 className="title-large">RescueRoute AI</h1>
            <p className="subtitle">Emergency Response System</p>

            {error && (
                <div style={{
                    width: '100%',
                    padding: '16px',
                    borderRadius: '16px',
                    backgroundColor: 'rgba(155, 28, 28, 0.1)',
                    color: '#9B1C1C',
                    textAlign: 'center',
                    marginBottom: '24px',
                    fontSize: '15px',
                    fontWeight: '500'
                }}>
                    {error}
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

            <div style={{ marginTop: 'auto', width: '100%', display: 'flex', justifyContent: 'center' }}>
                <ClayButton
                    onClick={async () => {
                        await authApi.logout();
                        navigate('/user/login');
                    }}
                    style={{
                        height: '48px',
                        fontSize: '14px',
                        background: 'transparent',
                        boxShadow: 'none',
                        color: 'var(--text-secondary)',
                        textDecoration: 'none'
                    }}
                >
                    Logout
                </ClayButton>
            </div>
        </div>
    );
};

export default EmergencyScreen;
