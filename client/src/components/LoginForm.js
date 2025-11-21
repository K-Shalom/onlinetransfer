import React, { useState } from 'react';
import { Box, Button, TextField, Typography, Avatar, Link } from '@mui/material';
import { Link as RouterLink, useNavigate } from 'react-router-dom';
import Loader from './Loader';
import { toast } from 'react-toastify';
import { useAuth } from '../context/AuthContext';

export default function LoginForm() {
  const [form, setForm] = useState({ email: '', password: '' });
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();
  const { login } = useAuth();

  const handleChange = e => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async e => {
    e.preventDefault();
    setLoading(true);
    try {
      const result = await login(form.email, form.password);
      if (result.success) {
        toast.success('Login successful!');
        navigate('/dashboard', { replace: true });
      } else {
        toast.error(result.message || 'Login failed. Please try again.');
      }
    } catch (err) {
      console.error('Login error:', err);
      toast.error(err?.message || 'Login failed. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Box maxWidth={400} mx="auto" mt={4} p={3} boxShadow={3} borderRadius={2} bgcolor="background.paper">
      <Box display="flex" flexDirection="column" alignItems="center" mb={2}>
        <Avatar sx={{ bgcolor: 'secondary.main', width: 56, height: 56 }}>L</Avatar>
        <Typography variant="h5" mt={1}>Login</Typography>
      </Box>
      <form onSubmit={handleSubmit}>
        <TextField label="Email" name="email" type="email" value={form.email} onChange={handleChange} fullWidth margin="normal" required />
        <TextField label="Password" name="password" type="password" value={form.password} onChange={handleChange} fullWidth margin="normal" required />
        <Box mt={2} position="relative">
          <Button type="submit" variant="contained" color="secondary" fullWidth disabled={loading} sx={{ minHeight: 40, mb: 2 }}>
            {loading ? <Loader /> : 'Login'}
          </Button>
          <Box textAlign="center" mt={2}>
            <Typography variant="body2">
              Don't have an account?{' '}
              <Link component={RouterLink} to="/register" color="primary">
                Sign Up
              </Link>
            </Typography>
          </Box>
        </Box>
      </form>
    </Box>
  );
}
