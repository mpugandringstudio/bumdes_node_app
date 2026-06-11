/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState } from 'react';
import { Warehouse, ArrowUpRight, ArrowDownLeft, AlertCircle, History, Package } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { InventoryLog, WarehouseStock, ProductType } from '../types';

export default function WarehouseModule() {
  const [stocks, setStocks] = useState<WarehouseStock[]>([
    { id: '1', productType: 'Bungkil Sawit', currentStock: 15.5, minStock: 5.0 },
    { id: '2', productType: 'Beras', currentStock: 450, minStock: 500 },
  ]);

  const [logs, setLogs] = useState<InventoryLog[]>([
    { id: 'L001', productType: 'Bungkil Sawit', type: 'IN', quantity: 10, timestamp: new Date(Date.now() - 3600000).toISOString() },
    { id: 'L002', productType: 'Beras', type: 'OUT', quantity: 50, timestamp: new Date(Date.now() - 7200000).toISOString() },
    { id: 'L003', productType: 'Bungkil Sawit', type: 'OUT', quantity: 4.5, timestamp: new Date(Date.now() - 86400000).toISOString() },
  ]);

  const [newLog, setNewLog] = useState<{ productType: ProductType, type: 'IN' | 'OUT', quantity: number }>({
    productType: 'Bungkil Sawit',
    type: 'IN',
    quantity: 0
  });

  const handleAddLog = () => {
    if (newLog.quantity <= 0) return;

    const log: InventoryLog = {
      id: `L${Math.floor(Math.random() * 1000)}`,
      productType: newLog.productType,
      type: newLog.type,
      quantity: newLog.quantity,
      timestamp: new Date().toISOString()
    };

    setLogs([log, ...logs]);

    // Update stocks
    setStocks(prev => prev.map(s => {
      if (s.productType === newLog.productType) {
        const change = newLog.type === 'IN' ? newLog.quantity : -newLog.quantity;
        return { ...s, currentStock: Math.max(0, s.currentStock + change) };
      }
      return s;
    }));

    setNewLog({ ...newLog, quantity: 0 });
  };

  return (
    <div className="space-y-8">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-slate-800 flex items-center gap-3">
          <span className="w-2 h-8 bg-indigo-500 rounded-full"></span> 
          Inventaris Gudang
        </h2>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
        {stocks.map((stock) => (
          <Card key={stock.id} className={`rounded-2xl border-none shadow-xl overflow-hidden relative ${stock.currentStock < stock.minStock ? 'hover:shadow-red-200/50 transition-shadow' : 'hover:shadow-indigo-100'}`}>
            <CardHeader className={`flex flex-row items-center justify-between space-y-0 pb-2 relative z-10 ${stock.currentStock < stock.minStock ? 'bg-red-50/50' : 'bg-indigo-50/30'}`}>
              <div className="space-y-1">
                <CardTitle className="text-lg font-black text-slate-800 tracking-tight uppercase">{stock.productType}</CardTitle>
                <CardDescription className="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                  Limit Aman: {stock.minStock} {stock.productType === 'Beras' ? 'Kg' : 'Ton'}
                </CardDescription>
              </div>
              <div className={`p-3 rounded-xl ${stock.currentStock < stock.minStock ? 'bg-red-100 text-red-600' : 'bg-indigo-100 text-indigo-600'}`}>
                <Package className={`h-6 w-6 ${stock.currentStock < stock.minStock ? 'animate-bounce' : ''}`} />
              </div>
            </CardHeader>
            <CardContent className="pt-8 pb-8 relative z-10 bg-white">
              <div className="flex items-baseline gap-2">
                <span className={`text-6xl font-black tracking-tighter ${stock.currentStock < stock.minStock ? 'text-red-600' : 'text-slate-800'}`}>
                  {stock.currentStock.toLocaleString('id-ID')}
                </span>
                <span className="text-slate-400 font-black uppercase text-sm tracking-widest">{stock.productType === 'Beras' ? 'Kg' : 'Ton'}</span>
              </div>
              {stock.currentStock < stock.minStock && (
                <div className="mt-6 flex items-center justify-between bg-red-600 text-white rounded-xl p-4 shadow-lg shadow-red-200">
                  <div className="flex items-center gap-3">
                    <AlertCircle className="h-5 w-5" />
                    <span className="text-xs font-black uppercase tracking-widest">Stock Critical!</span>
                  </div>
                  <Button variant="ghost" size="sm" className="bg-white/20 text-white text-[10px] font-black uppercase border-none h-8 px-4">RESTOCK NOW</Button>
                </div>
              )}
              {! (stock.currentStock < stock.minStock) && (
                <div className="mt-6 px-3 py-1 bg-green-50 text-green-600 border border-green-100 rounded-lg text-[10px] font-black uppercase tracking-widest w-fit">
                  STATUS: OPTIMAL
                </div>
              )}
            </CardContent>
          </Card>
        ))}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <Card className="lg:col-span-1 border-slate-200 shadow-sm rounded-2xl overflow-hidden">
          <CardHeader className="bg-slate-900 text-white p-6">
            <CardTitle className="text-sm font-black flex items-center gap-2 uppercase tracking-widest">
              <ArrowUpRight className="h-4 w-4 text-indigo-400" /> Log Transaksi
            </CardTitle>
          </CardHeader>
          <CardContent className="p-8 space-y-6">
            <div className="space-y-2">
              <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Pilih Komoditas</Label>
              <Select value={newLog.productType} onValueChange={(v) => setNewLog(prev => ({ ...prev, productType: v as ProductType }))}>
                <SelectTrigger className="bg-slate-50 border-slate-200 h-12 rounded-xl focus:ring-0 shadow-inner"><SelectValue placeholder="Pilih barang" /></SelectTrigger>
                <SelectContent className="bg-white">
                  <SelectItem value="Bungkil Sawit">Bungkil Sawit</SelectItem>
                  <SelectItem value="Beras">Beras BUMDes</SelectItem>
                </SelectContent>
              </Select>
            </div>
            <div className="space-y-2">
              <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Pergerakan Barang</Label>
              <div className="grid grid-cols-2 gap-4">
                <Button 
                  type="button"
                  variant={newLog.type === 'IN' ? 'default' : 'outline'}
                  className={`h-12 rounded-xl font-black ${newLog.type === 'IN' ? 'bg-indigo-600 shadow-lg shadow-indigo-100' : 'text-slate-400 border-slate-200'}`}
                  onClick={() => setNewLog(prev => ({ ...prev, type: 'IN' }))}
                >
                  MASUK (+)
                </Button>
                <Button 
                  type="button"
                  variant={newLog.type === 'OUT' ? 'default' : 'outline'}
                  className={`h-12 rounded-xl font-black ${newLog.type === 'OUT' ? 'bg-slate-900 shadow-lg' : 'text-slate-400 border-slate-200'}`}
                  onClick={() => setNewLog(prev => ({ ...prev, type: 'OUT' }))}
                >
                  KELUAR (-)
                </Button>
              </div>
            </div>
            <div className="space-y-2">
              <Label className="text-[10px] font-black uppercase text-slate-400 tracking-widest">Tonase / Jumlah ({newLog.productType === 'Beras' ? 'Kg' : 'Ton'})</Label>
              <Input 
                type="number" 
                placeholder="0.0" 
                className="bg-slate-50 border-slate-200 h-12 rounded-xl font-bold text-lg"
                value={newLog.quantity || ''}
                onChange={(e) => setNewLog(prev => ({ ...prev, quantity: Number(e.target.value) }))}
              />
            </div>
            <Button className="w-full h-14 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-black uppercase text-sm shadow-xl shadow-indigo-100 mt-4" onClick={handleAddLog} disabled={!newLog.quantity}>
              REKAM MUTASI STOK
            </Button>
          </CardContent>
        </Card>

        <Card className="lg:col-span-2 border-slate-200 shadow-sm rounded-2xl overflow-hidden">
          <CardHeader className="flex flex-row items-center justify-between border-b bg-slate-50/50 py-4 px-6">
            <CardTitle className="text-sm font-bold flex items-center gap-2 uppercase tracking-widest text-slate-500">
              <History className="h-4 w-4" /> Riwayat Mutasi Gudang
            </CardTitle>
          </CardHeader>
          <CardContent className="p-0">
            <Table>
              <TableHeader className="bg-slate-50/80">
                <TableRow className="border-none">
                  <TableHead className="pl-6 font-bold uppercase text-[10px] tracking-widest text-slate-400">Waktu</TableHead>
                  <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Barang</TableHead>
                  <TableHead className="font-bold uppercase text-[10px] tracking-widest text-slate-400">Tipe</TableHead>
                  <TableHead className="text-right pr-6 font-bold uppercase text-[10px] tracking-widest text-slate-400">Perubahan</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {logs.map((log) => (
                  <TableRow key={log.id} className="hover:bg-slate-50/50 transition-colors border-slate-100">
                    <TableCell className="pl-6 text-[11px] font-mono text-slate-400">
                      {new Date(log.timestamp).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}
                    </TableCell>
                    <TableCell className="font-black text-slate-700 text-sm">{log.productType}</TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        {log.type === 'IN' ? (
                          <div className="p-1 bg-green-100 rounded text-green-600"><ArrowDownLeft className="h-3 w-3" /></div>
                        ) : (
                          <div className="p-1 bg-indigo-100 rounded text-indigo-600"><ArrowUpRight className="h-3 w-3" /></div>
                        )}
                        <span className={`text-[10px] font-black uppercase ${log.type === 'IN' ? 'text-green-700' : 'text-indigo-700'}`}>
                          {log.type === 'IN' ? 'Stok Masuk' : 'Stok Keluar'}
                        </span>
                      </div>
                    </TableCell>
                    <TableCell className={`text-right pr-6 font-black ${log.type === 'IN' ? 'text-green-600' : 'text-indigo-600'}`}>
                      {log.type === 'IN' ? '+' : '-'} {log.quantity} <span className="text-[10px] opacity-50">{log.productType === 'Beras' ? 'Kg' : 'Ton'}</span>
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </CardContent>
        </Card>
      </div>
    </div>
  );
}
