import React, { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { ClayButton, ClayInput } from '../components/ClayComponents';
import { authApi } from '../api';

const Signup = () => {
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);
    const navigate = useNavigate();

    const handleSignup = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);

        const result = await authApi.signup(name, email, password);

        setLoading(false);
        if (result.success) {
            navigate('/user/login?signup=success');
        } else {
            setError(result.error || 'Registration failed');
        }
    };

    return (
        <div className="clay-container">
            <h1 className="title-large" style={{ marginBottom: '10px' }}>Join RescueRoute</h1>
            <p className="subtitle" style={{ marginBottom: '40px' }}>Create an account to report emergencies</p>

            <form onSubmit={handleSignup} style={{ width: '100%', padding: '0 10px' }}>
                {error && (
                    <div style={{
                        color: 'var(--emergency-red)',
                        fontSize: '14px',
                        textAlign: 'center',
                        marginBottom: '16px',
                        padding: '10px',
                        background: 'rgba(155, 28, 28, 0.05)',
                        borderRadius: '12px'
                    }}>
                        {error}
                    </div>
                )}
                <ClayInput
                    label="Full Name"
                    placeholder="Enter your name"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    required
                />
                <ClayInput
                    label="Email Address"
                    type="email"
                    placeholder="name@example.com"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    required
                />
                <ClayInput
                    label="Password"
                    type="password"
                    placeholder="••••••••"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    required
                />

                <ClayButton
                    type="submit"
                    disabled={loading}
                    style={{ marginTop: '16px', marginBottom: '24px' }}
                >
                    {loading ? 'Creating Account...' : 'Create Account'}
                </ClayButton>
            </form>

            <div style={{ marginTop: 'auto', textAlign: 'center' }}>
                <p style={{ fontSize: '14px', color: 'var(--text-secondary)' }}>
                    Already have an account? <Link to="/user/login" style={{ color: 'var(--text-primary)', fontWeight: '700', textDecoration: 'none' }}>Log In</Link>
                </p>
            </div>
        </div>
    );
};

export default Signup;
