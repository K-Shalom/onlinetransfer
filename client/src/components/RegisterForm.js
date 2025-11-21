import React, { useState } from 'react';
import { 
  Box, 
  Button, 
  TextField, 
  Typography, 
  MenuItem, 
  Avatar, 
  Link, 
  Paper,
  Grid,
  IconButton,
  Tooltip
} from '@mui/material';
import { Link as RouterLink } from 'react-router-dom';
import { toast } from 'react-toastify';
import { register } from '../services/api';
import ContentCopyIcon from '@mui/icons-material/ContentCopy';
import OpenInNewIcon from '@mui/icons-material/OpenInNew';
import CheckCircleOutlineIcon from '@mui/icons-material/CheckCircleOutline';

const roles = [
  { value: 'club', label: 'Club' },
  { value: 'admin', label: 'Admin' }
];

export default function RegisterForm() {
  const [form, setForm] = useState({ 
    name: '', 
    email: '', 
    password: '', 
    role: 'club' 
  });
  const [loading, setLoading] = useState(false);
  const [verificationData, setVerificationData] = useState(null);

  const handleChange = e => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async e => {
    e.preventDefault();
    setLoading(true);
    try {
      const response = await register(form);
      
      if (response.data.success) {
        // Check for both possible response formats
        const verificationUrl = response.data.verification_url || response.data.verificationUrl;
        if (verificationUrl) {
          setVerificationData({
            url: verificationUrl,
            message: response.data.message || 'Registration successful! Please verify your email.'
          });
        } else {
          toast.success(response.data.message || 'Registration successful!');
          // Optionally redirect to login
          // navigate('/login');
        }
      } else {
        toast.error(response.data.message || 'Registration failed. Please try again.');
      }
    } catch (error) {
      console.error('Registration error:', error);
      const errorMessage = error.response?.data?.message || 'Registration failed. Please try again.';
      toast.error(errorMessage);
    } finally {
      setLoading(false);
    }
  };
  
  const handleCopyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    toast.success('Link copied to clipboard!');
  };

  if (verificationData) {
    return (
      <Paper elevation={3} sx={{ maxWidth: 600, mx: 'auto', mt: 4, p: 4 }}>
        <Box textAlign="center" mb={4}>
          <CheckCircleOutlineIcon 
            color="success" 
            sx={{ fontSize: 60, mb: 2 }}
          />
          <Typography variant="h5" gutterBottom>
            Registration Successful!
          </Typography>
          <Typography color="text.secondary" paragraph>
            {verificationData.message}
          </Typography>
        </Box>

        <Paper 
          variant="outlined" 
          sx={{ 
            p: 2, 
            mb: 3, 
            backgroundColor: 'action.hover',
            position: 'relative'
          }}
        >
          <Typography variant="body2" color="text.secondary" gutterBottom>
            Click below to verify your email:
          </Typography>
          <Box 
            sx={{
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'space-between',
              backgroundColor: 'background.paper',
              p: 1.5,
              borderRadius: 1,
              border: '1px solid',
              borderColor: 'divider',
              wordBreak: 'break-all',
              mb: 2
            }}
          >
            <Typography variant="body2" component="span" sx={{ flex: 1, pr: 1 }}>
              {verificationData.url}
            </Typography>
            <Box>
              <Tooltip title="Copy to clipboard">
                <IconButton 
                  size="small" 
                  onClick={() => handleCopyToClipboard(verificationData.url)}
                  color="primary"
                >
                  <ContentCopyIcon fontSize="small" />
                </IconButton>
              </Tooltip>
              <Tooltip title="Open in new tab">
                <IconButton 
                  size="small" 
                  href={verificationData.url} 
                  target="_blank"
                  rel="noopener noreferrer"
                  color="primary"
                >
                  <OpenInNewIcon fontSize="small" />
                </IconButton>
              </Tooltip>
            </Box>
          </Box>
          
          <Button
            fullWidth
            variant="contained"
            color="primary"
            size="large"
            href={verificationData.url}
            target="_blank"
            endIcon={<OpenInNewIcon />}
            sx={{ mt: 2 }}
          >
            Verify Email Now
          </Button>
        </Paper>

        <Box textAlign="center" mt={3}>
          <Typography variant="body2" color="text.secondary">
            Already verified?{' '}
            <Link component={RouterLink} to="/login" color="primary">
              Go to Login
            </Link>
          </Typography>
        </Box>
      </Paper>
    );
  }

  return (
    <Paper elevation={3} sx={{ maxWidth: 500, mx: 'auto', mt: 4, p: 4 }}>
      <Box textAlign="center" mb={3}>
        <Avatar 
          sx={{ 
            bgcolor: 'primary.main', 
            width: 60, 
            height: 60,
            mb: 2,
            mx: 'auto'
          }}
        >
          R
        </Avatar>
        <Typography variant="h5" component="h1" gutterBottom>
          Create an Account
        </Typography>
        <Typography variant="body2" color="text.secondary">
          Fill in the form below to create your account
        </Typography>
      </Box>

      <form onSubmit={handleSubmit}>
        <Grid container spacing={2}>
          <Grid item xs={12}>
            <TextField
              fullWidth
              label="Full Name"
              name="name"
              value={form.name}
              onChange={handleChange}
              required
              margin="normal"
              variant="outlined"
            />
          </Grid>
          <Grid item xs={12}>
            <TextField
              fullWidth
              label="Email Address"
              name="email"
              type="email"
              value={form.email}
              onChange={handleChange}
              required
              margin="normal"
              variant="outlined"
            />
          </Grid>
          <Grid item xs={12}>
            <TextField
              fullWidth
              label="Password"
              name="password"
              type="password"
              value={form.password}
              onChange={handleChange}
              required
              margin="normal"
              variant="outlined"
              helperText="Password must be at least 6 characters"
            />
          </Grid>
          <Grid item xs={12}>
            <TextField
              select
              fullWidth
              label="Account Type"
              name="role"
              value={form.role}
              onChange={handleChange}
              margin="normal"
              variant="outlined"
            >
              {roles.map((option) => (
                <MenuItem key={option.value} value={option.value}>
                  {option.label}
                </MenuItem>
              ))}
            </TextField>
          </Grid>
        </Grid>

        <Box mt={3}>
          <Button
            type="submit"
            fullWidth
            variant="contained"
            color="primary"
            size="large"
            disabled={loading}
            sx={{ py: 1.5 }}
          >
            {loading ? 'Creating Account...' : 'Create Account'}
          </Button>
        </Box>

        <Box mt={2} textAlign="center">
          <Typography variant="body2" color="text.secondary">
            Already have an account?{' '}
            <Link component={RouterLink} to="/login" color="primary">
              Sign In
            </Link>
          </Typography>
        </Box>
      </form>
    </Paper>
  );
}
