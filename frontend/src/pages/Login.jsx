import React, { useState, useEffect } from 'react';
import { useNavigate, useSearchParams, Link } from 'react-router-dom';
import { ClayButton, ClayInput } from '../components/ClayComponents';
import { authApi } from '../api';

const Login = ({ forcedRole }) => {
  const [searchParams] = useSearchParams();
  // If forcedRole is provided, use it. Otherwise fallback to query param or default 'admin'
  const initialRole = forcedRole || searchParams.get('role') || 'user';
  const [role, setRole] = useState(initialRole);
  const [identifier, setIdentifier] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  useEffect(() => {
    if (forcedRole) {
      setRole(forcedRole);
    } else if (searchParams.get('role')) {
      setRole(searchParams.get('role'));
    }
  }, [searchParams, forcedRole]);

  const handleLogin = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    const result = await authApi.login(identifier, password, role);

    setLoading(false);
    if (result.success) {
      if (role === 'admin') navigate('/admin/dashboard');
      else if (role === 'evacuator') navigate('/evacuator/tasks');
      else navigate('/user/emergency');
    } else {
      setError(result.error || 'Authentication failed');
    }
  };

  const getTitle = () => {
    switch (role) {
      case 'admin': return 'Admin Portal';
      case 'evacuator': return 'Evacuator Login';
      case 'user': return 'User Login';
      default: return 'Login';
    }
  };

  const getIdentifierLabel = () => {
    switch (role) {
      case 'admin': return 'Admin ID';
      case 'evacuator': return 'Team Name';
      case 'user': return 'Email Address';
      default: return 'Identifier';
    }
  };

  return (
    <div className="clay-container">
      <h1 className="title-large" style={{ marginBottom: '40px' }}>
        {getTitle()}
      </h1>

      <form onSubmit={handleLogin} style={{ width: '100%', padding: '0 10px' }}>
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
          label={getIdentifierLabel()}
          placeholder={role === 'admin' ? 'admin_01' : role === 'user' ? 'user@example.com' : 'Alpha Team'}
          value={identifier}
          onChange={(e) => setIdentifier(e.target.value)}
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
          {loading ? 'Authenticating...' : 'Authenticate'}
        </ClayButton>
      </form>

      {role === 'user' && (
        <div style={{ marginTop: '24px', textAlign: 'center' }}>
          <p style={{ fontSize: '14px', color: 'var(--text-secondary)' }}>
            Don't have an account? <Link to="/user/signup" style={{ color: 'var(--text-primary)', fontWeight: '700', textDecoration: 'none' }}>Sign Up</Link>
          </p>
        </div>
      )}

      {!forcedRole && (

        <div style={{ display: 'flex', flexDirection: 'column', gap: '8px', alignItems: 'center', width: '100%' }}>
          {/* Role switcher hidden if forcedRole is present */}
          <div style={{ display: 'flex', gap: '8px', flexWrap: 'wrap', justifyContent: 'center' }}>
            <ClayButton
              onClick={() => setRole('admin')}
              style={{
                height: '36px',
                padding: '0 12px',
                fontSize: '12px',
                background: role === 'admin' ? 'var(--text-primary)' : 'transparent',
                boxShadow: 'none',
                color: role === 'admin' ? '#fff' : 'var(--text-secondary)'
              }}
            >
              Admin
            </ClayButton>
            <ClayButton
              onClick={() => setRole('evacuator')}
              style={{
                height: '36px',
                padding: '0 12px',
                fontSize: '12px',
                background: role === 'evacuator' ? 'var(--text-primary)' : 'transparent',
                boxShadow: 'none',
                color: role === 'evacuator' ? '#fff' : 'var(--text-secondary)'
              }}
            >
              Evacuator
            </ClayButton>
            <ClayButton
              onClick={() => setRole('user')}
              style={{
                height: '36px',
                padding: '0 12px',
                fontSize: '12px',
                background: role === 'user' ? 'var(--text-primary)' : 'transparent',
                boxShadow: 'none',
                color: role === 'user' ? '#fff' : 'var(--text-secondary)'
              }}
            >
              User
            </ClayButton>
          </div>
        </div>
      )}
    </div>
  );
};

export default Login;
