/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import { CreditCard, Wallet, Banknote, History, Plus, Receipt, Calculator, RefreshCw } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { BRILinkTransaction, BRILinkSummary, BRILinkTransactionType } from '../types';

export default function BRILinkModule() {
  const [summary, setSummary] = useState<BRILinkSummary>({
    cashBalance: 2450000,
    bankBalance: 15750000,
    lastReconDate: new Date().toISOString()
  });

  const [transactions, setTransactions] = useState<BRILinkTransaction[]>([
    { id: 'TX001', type: 'Tarik Tunai', amount: 500000, adminFee: 5000, total: 505000, timestamp: new Date().toISOString(), status: 'Berhasil' },
    { id: 'TX002', type: 'Transfer', amount: 1000000, adminFee: 5000, total: 1005000, timestamp: new Date(Date.now() - 3600000).toISOString(), status: 'Berhasil' },
    { id: 'TX003', type: 'Pembayaran Tagihan/Token', amount: 152000, adminFee: 3000, total: 155000, timestamp: new Date(Date.now() - 7200000).toISOString(), status: 'Berhasil' },
  ]);

  const [newTx, setNewTx] = useState({
    type: 'Tarik Tunai' as BRILinkTransactionType,
    amount: 0,
    adminFee: 5000
  });

  const totalFee = transactions.reduce((acc, curr) => acc + curr.adminFee, 0);

  const handleTypeChange = (type: BRILinkTransactionType) => {
    let fee = 5000;
    if (type === 'Pembayaran Tagihan/Token') fee = 3000;
    setNewTx(prev => ({ ...prev, type, adminFee: fee }));
  };

  const handleAddTransaction = () => {
    if (newTx.amount <= 0) return;
    
    const transaction: BRILinkTransaction = {
      id: `TX${Math.floor(Math.random() * 1000)}`,
      type: newTx.type,
      amount: newTx.amount,
      adminFee: newTx.adminFee,
      total: Number(newTx.amount) + Number(newTx.adminFee),
      timestamp: new Date().toISOString(),
      status: 'Berhasil'
    };

    setTransactions([transaction, ...transactions]);
    
    // Update summary
    setSummary(prev => {
      let cash = prev.cashBalance;
      let bank = prev.bankBalance;
      
      if (newTx.type === 'Tarik Tunai') {
        cash -= newTx.amount; // Give cash to customer
        bank += newTx.amount + newTx.adminFee; // Receive in bank
      } else {
        cash += newTx.amount + newTx.adminFee; // Customer pays cash
        bank -= newTx.amount; // Pay from bank
      }
      
      return { ...prev, cashBalance: cash, bankBalance: bank };
    });

    setNewTx({ ...newTx, amount: 0 });
  };

  return (
    <div className="space-y-8">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-slate-800 flex items-center gap-3">
          <span className="w-2 h-8 bg-indigo-500 rounded-full"></span> 
          Manajemen Agen BRILink
        </h2>
        <Button variant="outline" className="gap-2 border-slate-200 text-slate-600 bg-white shadow-sm font-bold uppercase text-[10px] tracking-widest px-6 h-12 rounded-xl" onClick={() => setSummary(prev => ({ ...prev, lastReconDate: new Date().toISOString() }))}>
          <RefreshCw className="h-4 w-4" /> Rekonsiliasi Kas
        </Button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <Card className="bg-indigo-600 text-white border-none shadow-2xl shadow-indigo-200 rounded-2xl p-4 overflow-hidden relative group">
          <div className="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 group-hover:scale-110 transition-transform"></div>
          <CardHeader className="pb-2 relative z-10">
            <CardTitle className="text-[10px] font-black opacity-60 uppercase tracking-[0.2em]">Saldo Rekening Bank</CardTitle>
          </CardHeader>
          <CardContent className="relative z-10 pt-4">
            <div className="text-4xl font-black tracking-tighter italic">Rp {summary.bankBalance.toLocaleString('id-ID')}</div>
            <p className="text-[10px] mt-4 opacity-100 flex items-center gap-2 bg-white/20 w-fit px-3 py-1 rounded-full font-bold uppercase tracking-widest">
              <Wallet className="h-3 w-3" /> Saldo M-Banking App
            </p>
          </CardContent>
        </Card>

        <Card className="bg-emerald-600 text-white border-none shadow-2xl shadow-emerald-100 rounded-2xl p-4 overflow-hidden relative group">
          <div className="absolute bottom-0 left-0 w-32 h-32 bg-black/10 rounded-full -ml-16 -mb-16 group-hover:scale-110 transition-transform"></div>
          <CardHeader className="pb-2 relative z-10">
            <CardTitle className="text-[10px] font-black opacity-60 uppercase tracking-[0.2em]">Tunai di Laci (Fisik)</CardTitle>
          </CardHeader>
          <CardContent className="relative z-10 pt-4">
            <div className="text-4xl font-black tracking-tighter italic">Rp {summary.cashBalance.toLocaleString('id-ID')}</div>
            <p className="text-[10px] mt-4 opacity-100 flex items-center gap-2 bg-black/20 w-fit px-3 py-1 rounded-full font-bold uppercase tracking-widest">
              <Banknote className="h-3 w-3" /> Cash Monitoring
            </p>
          </CardContent>
        </Card>

        <Card className="bg-white border-slate-200 shadow-xl rounded-2xl p-4 border-l-4 border-l-indigo-500 overflow-hidden relative">
          <CardHeader className="pb-2">
            <CardTitle className="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Profit Hari Ini</CardTitle>
          </CardHeader>
          <CardContent className="pt-4">
            <div className="flex justify-between items-center mb-1">
              <div className="text-3xl font-black text-slate-800 tracking-tighter italic">Rp {totalFee.toLocaleString('id-ID')}</div>
              <Badge className="bg-green-100 text-green-700 border-green-200 text-[10px] font-black px-2">+12.4%</Badge>
            </div>
            <p className="text-[10px] mt-4 text-slate-400 flex items-center gap-2 font-bold uppercase tracking-widest">
              <Calculator className="h-3 w-3" /> Akumulasi Fee Transaksi
            </p>
          </CardContent>
        </Card>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-4">
        <Card className="lg:col-span-4 border-slate-900 bg-slate-900 text-white rounded-3xl shadow-2xl overflow-hidden self-start">
          <CardHeader className="p-8 pb-4">
            <CardTitle className="text-xl font-black flex items-center gap-3 italic">
              <div className="p-2 bg-indigo-500 rounded-lg"><Receipt className="h-5 w-5 text-white" /></div>
              TRANSAKSI BARU
            </CardTitle>
          </CardHeader>
          <CardContent className="p-8 pt-4 space-y-6">
            <div className="space-y-2">
              <Label className="text-[10px] font-bold uppercase text-slate-500 tracking-widest">Jenis Transaksi</Label>
              <Select value={newTx.type} onValueChange={(v) => handleTypeChange(v as BRILinkTransactionType)}>
                <SelectTrigger className="bg-slate-800 border-slate-700 h-14 rounded-2xl text-white font-bold"><SelectValue placeholder="Pilih Layanan" /></SelectTrigger>
                <SelectContent className="bg-slate-800 text-white border-slate-700">
                  <SelectItem value="Tarik Tunai">Tarik Tunai</SelectItem>
                  <SelectItem value="Transfer">Kirim Uang (Transfer)</SelectItem>
                  <SelectItem value="Pembayaran Tagihan/Token">Tagihan & Token Listrik</SelectItem>
                </SelectContent>
              </Select>
            </div>
            <div className="space-y-2">
              <Label className="text-[10px] font-bold uppercase text-slate-500 tracking-widest">Nominal Dasar</Label>
              <div className="relative">
                <span className="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-500">Rp</span>
                <Input 
                  type="number" 
                  placeholder="0" 
                  className="bg-slate-800 border-slate-700 h-14 rounded-2xl pl-12 text-xl font-black text-indigo-400 placeholder:text-slate-700"
                  value={newTx.amount || ''}
                  onChange={(e) => setNewTx(prev => ({ ...prev, amount: Number(e.target.value) }))}
                />
              </div>
            </div>
            <div className="space-y-2">
              <Label className="text-[10px] font-bold uppercase text-slate-500 tracking-widest">Biaya Admin (Fee)</Label>
              <Input 
                type="number" 
                className="bg-slate-800 border-slate-700 h-12 rounded-xl text-slate-400"
                value={newTx.adminFee}
                onChange={(e) => setNewTx(prev => ({ ...prev, adminFee: Number(e.target.value) }))}
              />
            </div>
            <div className="pt-6 border-t border-slate-800 mt-4">
              <div className="flex justify-between items-center mb-6">
                <span className="text-xs font-bold uppercase text-slate-500 tracking-widest">Total Tagihan</span>
                <span className="text-3xl font-black text-indigo-400 italic">
                  Rp {(Number(newTx.amount) + Number(newTx.adminFee)).toLocaleString('id-ID')}
                </span>
              </div>
              <Button className="w-full h-16 bg-indigo-600 hover:bg-indigo-700 rounded-2xl font-black uppercase tracking-widest text-sm shadow-xl shadow-indigo-900/50 transition-all active:scale-95" onClick={handleAddTransaction} disabled={!newTx.amount}>
                KONFIRMASI TRANSAKSI
              </Button>
            </div>
          </CardContent>
        </Card>

        <Card className="lg:col-span-8 border-slate-200 shadow-sm rounded-2xl overflow-hidden">
          <CardHeader className="flex flex-row items-center justify-between border-b bg-slate-50/50 py-4 px-8">
            <CardTitle className="text-sm font-black flex items-center gap-3 uppercase tracking-[0.2em] text-slate-500">
              <History className="h-4 w-4" /> Mutasi Transaksi Hari Ini
            </CardTitle>
            <Badge variant="outline" className="font-mono text-[9px] uppercase border-slate-200 text-slate-400">Live Updates</Badge>
          </CardHeader>
          <CardContent className="p-0">
            <Table>
              <TableHeader className="bg-slate-50/80">
                <TableRow className="border-none">
                  <TableHead className="pl-8 font-bold uppercase text-[10px] tracking-widest text-slate-400">Waktu</TableHead>
                  <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Layanan</TableHead>
                  <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Nominal Dasar</TableHead>
                  <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Fee</TableHead>
                  <TableHead className="text-right pr-8 font-bold uppercase text-[10px] tracking-widest text-slate-400">Total Akhir</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {transactions.map((tx) => (
                  <TableRow key={tx.id} className="hover:bg-slate-50/50 transition-colors border-slate-100">
                    <TableCell className="pl-8 text-[11px] font-mono text-slate-400">
                      {new Date(tx.timestamp).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className={`p-1.5 rounded-lg ${tx.type === 'Tarik Tunai' ? 'bg-red-50 text-red-600' : tx.type === 'Transfer' ? 'bg-indigo-50 text-indigo-600' : 'bg-amber-50 text-amber-600'}`}>
                          {tx.type === 'Tarik Tunai' ? <RefreshCw className="h-3 w-3" /> : tx.type === 'Transfer' ? <Plus className="h-3 w-3" /> : <Receipt className="h-3 w-3" />}
                        </div>
                        <span className="font-bold text-slate-700 text-xs">{tx.type}</span>
                      </div>
                    </TableCell>
                    <TableCell className="text-xs font-medium text-slate-500 italic">Rp {tx.amount.toLocaleString('id-ID')}</TableCell>
                    <TableCell className="text-green-600 font-black text-xs">Rp {tx.adminFee.toLocaleString('id-ID')}</TableCell>
                    <TableCell className="text-right pr-8 font-black text-slate-800">Rp {tx.total.toLocaleString('id-ID')}</TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
            {transactions.length === 0 && (
              <div className="p-20 text-center text-slate-300 font-black uppercase text-xs tracking-widest italic">Belum Ada Transaksi Tercatat</div>
            )}
          </CardContent>
        </Card>
      </div>
    </div>
  );
}
