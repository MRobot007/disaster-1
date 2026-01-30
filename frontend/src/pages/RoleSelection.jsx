import React from 'react';
import { useNavigate } from 'react-router-dom';
import { ClayButton } from '../components/ClayComponents';
import { User, Shield, Truck } from 'lucide-react';

const RoleSelection = () => {
    const navigate = useNavigate();

    const roles = [
        {
            title: 'Citizen',
            subtitle: 'Report an emergency',
            path: '/user/login',
            icon: <User size={32} />,
            color: 'var(--emergency-red)'
        },
        {
            title: 'Evacuator Team',
            subtitle: 'Access assigned tasks',
            path: '/evacuator/login',
            icon: <Truck size={32} />,
            color: '#D97706'
        },
        {
            title: 'Authority',
            subtitle: 'Coordinate response',
            path: '/admin/login',
            icon: <Shield size={32} />,
            color: 'var(--text-primary)'
        }
    ];

    return (
        <div className="clay-container">
            <div style={{ textAlign: 'center', marginBottom: '48px' }}>
                <h1 className="title-large" style={{ fontSize: '32px' }}>RescueRoute AI</h1>
                <p className="subtitle" style={{ fontSize: '16px' }}>Select your portal to continue</p>
            </div>

            <div style={{
                display: 'flex',
                flexDirection: 'column',
                gap: '20px',
                width: '100%',
                maxWidth: '400px',
                padding: '0 20px'
            }}>
                {roles.map((role) => (
                    <ClayButton
                        key={role.title}
                        onClick={() => navigate(role.path)}
                        style={{
                            height: 'auto',
                            padding: '24px',
                            display: 'flex',
                            flexDirection: 'column',
                            alignItems: 'center',
                            gap: '12px',
                            textAlign: 'center',
                            backgroundColor: '#fff'
                        }}
                    >
                        <div style={{
                            color: role.color,
                            backgroundColor: 'rgba(0,0,0,0.03)',
                            padding: '12px',
                            borderRadius: '16px',
                            marginBottom: '4px'
                        }}>
                            {role.icon}
                        </div>
                        <div>
                            <span style={{
                                display: 'block',
                                fontSize: '18px',
                                fontWeight: '700',
                                color: 'var(--text-primary)',
                                marginBottom: '4px'
                            }}>
                                {role.title}
                            </span>
                            <span style={{
                                display: 'block',
                                fontSize: '13px',
                                color: 'var(--text-secondary)',
                                fontWeight: '500'
                            }}>
                                {role.subtitle}
                            </span>
                        </div>
                    </ClayButton>
                ))}
            </div>

            <div style={{ marginTop: 'auto', padding: '40px 0', textAlign: 'center' }}>
                <p style={{ fontSize: '12px', color: 'var(--text-secondary)', fontWeight: '500', opacity: 0.7 }}>
                    © 2026 RescueRoute AI Coordination System
                </p>
            </div>
        </div>
    );
};

export default RoleSelection;
