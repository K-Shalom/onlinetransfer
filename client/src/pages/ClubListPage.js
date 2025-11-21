import React, { useEffect, useState } from 'react';
import { Box, Typography, TextField, IconButton, Button, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Checkbox, TablePagination, Paper } from '@mui/material';
import DeleteIcon from '@mui/icons-material/Delete';
import SearchIcon from '@mui/icons-material/Search';
import Loader from '../components/Loader';
import { toast } from 'react-toastify';
// TODO: Replace with real API endpoints
const getClubs = async () => Promise.resolve({ data: { clubs: [], total: 0 } });
const batchDeleteClubs = async () => Promise.resolve({ data: { success: true, deleted: 0 } });

export default function ClubListPage() {
  const [clubs, setClubs] = useState([]);
  const [selected, setSelected] = useState([]);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(10);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(false);

  const fetchClubs = async () => {
    setLoading(true);
    try {
      const res = await getClubs();
      setClubs(res.data.clubs);
      setTotal(res.data.total);
    } catch (err) {
      toast.error('Failed to fetch clubs.');
    }
    setLoading(false);
  };

  useEffect(() => {
    fetchClubs();
  }, [search, page, rowsPerPage]);

  const handleSelectAll = e => {
    setSelected(e.target.checked ? clubs.map(c => c.club_id) : []);
  };

  const handleSelect = id => {
    setSelected(selected.includes(id) ? selected.filter(s => s !== id) : [...selected, id]);
  };

  const handleBatchDelete = async () => {
    if (selected.length === 0) return;
    setLoading(true);
    try {
      const res = await batchDeleteClubs(selected);
      toast[res.data.success ? 'success' : 'error'](`Deleted ${res.data.deleted} clubs.`);
      setSelected([]);
      fetchClubs();
    } catch (err) {
      toast.error('Batch delete failed.');
    }
    setLoading(false);
  };

  return (
    <Box p={3}>
      <Typography variant="h4" mb={2}>Clubs</Typography>
      <Box display="flex" alignItems="center" mb={2}>
        <TextField label="Search" value={search} onChange={e => setSearch(e.target.value)} size="small" sx={{ mr: 2 }} />
        <IconButton color="primary" onClick={fetchClubs}><SearchIcon /></IconButton>
        <Button variant="contained" color="error" startIcon={<DeleteIcon />} onClick={handleBatchDelete} disabled={selected.length === 0 || loading} sx={{ ml: 2 }}>
          Delete Selected
        </Button>
      </Box>
      <Paper>
        {loading ? <Loader /> : (
          <TableContainer>
            <Table>
              <TableHead>
                <TableRow>
                  <TableCell padding="checkbox">
                    <Checkbox checked={selected.length === clubs.length && clubs.length > 0} onChange={handleSelectAll} />
                  </TableCell>
                  <TableCell>Name</TableCell>
                  <TableCell>Country</TableCell>
                  <TableCell>Manager</TableCell>
                  <TableCell>Status</TableCell>
                  <TableCell>Created At</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {clubs.map(club => (
                  <TableRow key={club.club_id} selected={selected.includes(club.club_id)}>
                    <TableCell padding="checkbox">
                      <Checkbox checked={selected.includes(club.club_id)} onChange={() => handleSelect(club.club_id)} />
                    </TableCell>
                    <TableCell>{club.club_name}</TableCell>
                    <TableCell>{club.country}</TableCell>
                    <TableCell>{club.manager}</TableCell>
                    <TableCell>{club.status}</TableCell>
                    <TableCell>{club.created_at}</TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
        )}
        <TablePagination
          component="div"
          count={total}
          page={page}
          onPageChange={(e, newPage) => setPage(newPage)}
          rowsPerPage={rowsPerPage}
          onRowsPerPageChange={e => { setRowsPerPage(parseInt(e.target.value, 10)); setPage(0); }}
        />
      </Paper>
    </Box>
  );
}
