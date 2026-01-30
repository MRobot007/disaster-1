import React, { useEffect, useState } from 'react';
import { Navigate, useNavigate } from 'react-router-dom';
import { authApi } from '../api';

const ProtectedRoute = ({ children, allowedRole }) => {
    const [loading, setLoading] = useState(true);
    const [authorized, setAuthorized] = useState(false);
    const navigate = useNavigate();

    useEffect(() => {
        const checkAuth = async () => {
            try {
                const result = await authApi.checkSession();

                if (result.success && result.user) {
                    if (result.user.role === allowedRole) {
                        setAuthorized(true);
                    } else {
                        // Wrong role - redirect to their dashboard or login
                        // For simplicity, redirect to their role's login to switch or dashboard if logged in
                        if (result.user.role === 'admin') navigate('/admin/dashboard');
                        else if (result.user.role === 'evacuator') navigate('/evacuator/tasks');
                        else if (result.user.role === 'user') navigate('/user/emergency');
                        else navigate(`/${allowedRole}/login`);
                    }
                } else {
                    // Not logged in
                    navigate(`/${allowedRole}/login`);
                }
            } catch (err) {
                console.error("Auth check failed", err);
                navigate(`/${allowedRole}/login`);
            } finally {
                setLoading(false);
            }
        };

        checkAuth();
    }, [allowedRole, navigate]);

    if (loading) {
        return (
            <div style={{ display: 'flex', justifyContent: 'center', alignItems: 'center', height: '100vh', background: '#FAFAF8' }}>
                <div style={{ color: 'var(--text-secondary)' }}>Loading...</div>
            </div>
        );
    }

    return authorized ? children : null;
};

export default ProtectedRoute;
