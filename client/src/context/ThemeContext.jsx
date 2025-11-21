import React, { createContext, useContext, useMemo, useState } from 'react';
import { createTheme, ThemeProvider as MUIThemeProvider } from '@mui/material/styles';
import CssBaseline from '@mui/material/CssBaseline';

export const ThemeContext = createContext();

const roleThemes = {
  admin: {
    palette: {
      mode: 'light',
      primary: {
        main: '#1976d2',
      },
      secondary: {
        main: '#dc004e',
      },
    },
  },
  club: {
    palette: {
      mode: 'light',
      primary: {
        main: '#2e7d32',
      },
      secondary: {
        main: '#ff8f00',
      },
    },
  },
  default: {
    palette: {
      mode: 'light',
      primary: {
        main: '#1565c0',
      },
      secondary: {
        main: '#7b1fa2',
      },
    },
  },
};

export const ThemeContextProvider = ({ children }) => {
  const [mode, setMode] = useState('light');
  const [role, setRole] = useState('default');

  const theme = useMemo(() => {
    const baseTheme = roleThemes[role] || roleThemes.default;
    
    return createTheme({
      ...baseTheme,
      palette: {
        ...baseTheme.palette,
        mode,
      },
      components: {
        MuiAppBar: {
          styleOverrides: {
            root: {
              backgroundColor: baseTheme.palette.primary.main,
              color: '#fff',
            },
          },
        },
      },
    });
  }, [mode, role]);

  const toggleColorMode = () => {
    setMode((prevMode) => (prevMode === 'light' ? 'dark' : 'light'));
  };

  const value = useMemo(
    () => ({ 
      theme, 
      toggleColorMode,
      setRole,
      mode
    }),
    [theme, mode]
  );

  return (
    <ThemeContext.Provider value={value}>
      <MUIThemeProvider theme={theme}>
        <CssBaseline />
        {children}
      </MUIThemeProvider>
    </ThemeContext.Provider>
  );
};

export const useThemeContext = () => {
  const context = useContext(ThemeContext);
  if (!context) {
    throw new Error('useThemeContext must be used within a ThemeContextProvider');
  }
  return context;
};

export default ThemeContext;
