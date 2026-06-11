/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState, useEffect } from 'react';
import { 
  Truck, 
  Warehouse, 
  CreditCard, 
  LayoutDashboard, 
  LogOut, 
  Settings, 
  Menu,
  ChevronRight,
  Bell,
  Search,
  User,
  AlertCircle,
  FileText,
  RefreshCw
} from 'lucide-react';
import { motion, AnimatePresence } from 'motion/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Toaster } from '@/components/ui/sonner';
import ArmadaModule from './components/ArmadaModule';
import WarehouseModule from './components/WarehouseModule';
import BRILinkModule from './components/BRILinkModule';

// Dashboard component
const Dashboard = () => (
  <div className="space-y-8">
    <div className="flex items-center justify-between">
      <h2 className="text-2xl font-bold text-slate-800 flex items-center gap-3">
        <span className="w-2 h-8 bg-indigo-500 rounded-full"></span> 
        Dashboard Overview
      </h2>
      <Badge variant="outline" className="font-mono text-[10px] text-slate-400">Terakhir Update: 5 Menit Lalu</Badge>
    </div>

    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <Card className="bg-white border-slate-200 shadow-sm hover:shadow-md transition-shadow">
        <CardHeader className="flex flex-row items-center justify-between pb-2">
          <CardTitle className="text-xs font-bold uppercase tracking-widest text-slate-400">Armada Aktif</CardTitle>
          <div className="p-2 bg-indigo-50 rounded-lg"><Truck className="h-4 w-4 text-indigo-500" /></div>
        </CardHeader>
        <CardContent>
          <div className="text-3xl font-black text-slate-800">12 / 15</div>
          <p className="text-[10px] text-slate-500 mt-1 font-medium bg-slate-50 py-1 px-2 rounded w-fit">3 UNIT MAINTENANCE</p>
        </CardContent>
      </Card>
      
      <Card className="bg-white border-red-100 shadow-sm hover:shadow-md transition-shadow">
        <CardHeader className="flex flex-row items-center justify-between pb-2">
          <CardTitle className="text-xs font-bold uppercase tracking-widest text-red-500">Alert Stok</CardTitle>
          <div className="p-2 bg-red-50 rounded-lg"><AlertCircle className="h-4 w-4 text-red-500" /></div>
        </CardHeader>
        <CardContent>
          <div className="text-3xl font-black text-red-600">01</div>
          <p className="text-[10px] text-red-600 mt-1 uppercase font-black tracking-tighter">Beras di bawah limit!</p>
        </CardContent>
      </Card>
      
      <Card className="bg-white border-blue-100 shadow-sm hover:shadow-md transition-shadow">
        <CardHeader className="flex flex-row items-center justify-between pb-2">
          <CardTitle className="text-xs font-bold uppercase tracking-widest text-blue-500">Fee BRILink</CardTitle>
          <div className="p-2 bg-blue-50 rounded-lg"><CreditCard className="h-4 w-4 text-blue-500" /></div>
        </CardHeader>
        <CardContent>
          <div className="text-3xl font-black text-slate-800">Rp 125rb</div>
          <p className="text-[10px] text-green-600 mt-1 uppercase font-bold bg-green-50 px-2 py-1 rounded w-fit">Laba Hari Ini</p>
        </CardContent>
      </Card>

      <Card className="bg-white border-green-100 shadow-sm hover:shadow-md transition-shadow">
        <CardHeader className="flex flex-row items-center justify-between pb-2">
          <CardTitle className="text-xs font-bold uppercase tracking-widest text-green-500">Total Kirim</CardTitle>
          <div className="p-2 bg-green-50 rounded-lg"><FileText className="h-4 w-4 text-green-500" /></div>
        </CardHeader>
        <CardContent>
          <div className="text-3xl font-black text-slate-800">42</div>
          <p className="text-[10px] text-slate-500 mt-1 font-medium italic">30 Hari Terakhir</p>
        </CardContent>
      </Card>
    </div>

    <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <Card className="border-slate-200">
        <CardHeader className="flex flex-row items-center justify-between border-b bg-slate-50/50">
          <CardTitle className="text-sm font-bold uppercase tracking-widest text-slate-600">Pengiriman Terbaru</CardTitle>
          <Button variant="ghost" size="sm" className="text-xs font-bold text-indigo-600">LIHAT SEMUA</Button>
        </CardHeader>
        <CardContent className="pt-6">
          <div className="space-y-4">
            {[
              { id: 'SJ001', plate: 'BA 1234 XY', load: 'CPO', driver: 'Ahmad', status: 'In Transit', time: 'Mulai 08:30' },
              { id: 'SJ002', plate: 'BA 5678 ZY', load: 'Limbah', driver: 'Budi', status: 'Completed', time: 'Selesai 07:15' },
              { id: 'SJ003', plate: 'BA 9012 BZ', load: 'Bungkil', driver: 'Cahyo', status: 'In Transit', time: 'Mulai 06:45' },
            ].map(log => (
              <div key={log.id} className="flex items-center justify-between p-4 border rounded-xl hover:bg-slate-50 transition-all cursor-pointer group">
                <div className="flex items-center gap-4">
                  <div className="p-3 bg-slate-100 rounded-lg group-hover:bg-indigo-100 transition-colors">
                    <Truck className="h-4 w-4 text-slate-500 group-hover:text-indigo-600" />
                  </div>
                  <div>
                    <p className="font-bold text-sm text-slate-800">{log.plate} - {log.load}</p>
                    <p className="text-[10px] text-slate-400 uppercase font-mono">{log.driver} · {log.id}</p>
                  </div>
                </div>
                <div className="text-right">
                  <Badge variant={log.status === 'Completed' ? 'outline' : 'default'} className={`text-[10px] uppercase font-black ${log.status === 'Completed' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-amber-100 text-amber-700 border-amber-200 hover:bg-amber-200'}`}>
                    {log.status === 'Completed' ? 'Selesai' : 'Dalam Jalan'}
                  </Badge>
                  <p className="text-[9px] text-slate-400 mt-1 font-mono">{log.time}</p>
                </div>
              </div>
            ))}
          </div>
        </CardContent>
      </Card>

      <Card className="border-slate-200">
        <CardHeader className="flex flex-row items-center justify-between border-b bg-slate-50/50">
          <CardTitle className="text-sm font-bold uppercase tracking-widest text-slate-600">Aktivitas Sistem</CardTitle>
          <Button variant="ghost" size="icon" className="h-8 w-8 text-slate-400"><RefreshCw className="h-3 w-3" /></Button>
        </CardHeader>
        <CardContent className="pt-6">
          <div className="space-y-4">
            <div className="flex gap-4 p-4 border-l-4 border-l-indigo-500 bg-indigo-50/30 rounded-r-lg">
              <div className="text-[10px] font-mono text-slate-400 mt-1 whitespace-nowrap">08:42</div>
              <div className="space-y-1">
                <p className="text-xs font-bold text-slate-800">[BRILink] Transaksi Baru</p>
                <p className="text-[10px] text-slate-500 uppercase font-medium">Tarik Tunai Rp 500,000 oleh Kasir 1</p>
              </div>
            </div>
            <div className="flex gap-4 p-4 border-l-4 border-l-red-500 bg-red-50/30 rounded-r-lg">
              <div className="text-[10px] font-mono text-red-400 mt-1 whitespace-nowrap">07:15</div>
              <div className="space-y-1">
                <p className="text-xs font-bold text-red-600">[Gudang] Alert Low Stock</p>
                <p className="text-[10px] text-red-500 uppercase font-medium">Stok Beras tinggal 450 Kg! (Limit 500 Kg)</p>
              </div>
            </div>
            <div className="flex gap-4 p-4 border-l-4 border-l-blue-500 bg-blue-50/30 rounded-r-lg">
              <div className="text-[10px] font-mono text-blue-400 mt-1 whitespace-nowrap">KEMARIN</div>
              <div className="space-y-1">
                <p className="text-xs font-bold text-slate-800">[Logistik] Pengiriman Selesai</p>
                <p className="text-[10px] text-slate-500 uppercase font-medium">SJ002 BA 5678 ZY Tiba di PT. Sawit Jaya</p>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  </div>
);


type Module = 'dashboard' | 'armada' | 'gudang' | 'brilink';

export default function App() {
  const [activeModule, setActiveModule] = useState<Module>('dashboard');
  const [sidebarOpen, setSidebarOpen] = useState(true);

  useEffect(() => {
    const link = (document.querySelector("link[rel*='icon']") as HTMLLinkElement) || document.createElement('link');
    link.type = 'image/svg+xml';
    link.rel = 'icon';
    link.href = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%236366f1'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='central' text-anchor='middle' fill='white' font-family='sans-serif' font-weight='bold' font-size='60'%3EB%3C/text%3E%3C/svg%3E";
    if (!document.querySelector("link[rel*='icon']")) {
      document.getElementsByTagName('head')[0].appendChild(link);
    }
  }, []);

  const menuItems = [
    { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
    { id: 'armada', label: 'Armada & Logistik', icon: Truck },
    { id: 'gudang', label: 'Inventaris Gudang', icon: Warehouse },
    { id: 'brilink', label: 'Agen BRILink', icon: CreditCard },
  ];

  return (
    <div className="min-h-screen bg-slate-50 flex font-sans text-slate-900">
      {/* Sidebar */}
      <motion.aside 
        initial={false}
        animate={{ width: sidebarOpen ? 260 : 80 }}
        className="bg-slate-900 text-white flex flex-col h-screen sticky top-0 shadow-xl overflow-hidden"
      >
        <div className="p-6 flex items-center gap-3 mb-4 overflow-hidden">
          <div className="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center font-bold text-xl shrink-0">B</div>
          {sidebarOpen && (
            <motion.h1 
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              className="text-xl font-bold tracking-tight whitespace-nowrap"
            >
              BUMDes <span className="text-indigo-400">Digital</span>
            </motion.h1>
          )}
        </div>

        <ScrollArea className="flex-1 px-4">
          <div className="space-y-2">
            {menuItems.map((item) => (
              <Button
                key={item.id}
                variant="ghost"
                className={`w-full justify-start gap-4 h-12 transition-all duration-200 ${
                  activeModule === item.id 
                    ? 'bg-indigo-600/20 text-indigo-400 border-l-4 border-indigo-500 rounded-r' 
                    : 'text-slate-400 hover:bg-slate-800 hover:text-white'
                } ${!sidebarOpen ? 'px-2 justify-center' : ''}`}
                onClick={() => setActiveModule(item.id as Module)}
              >
                <item.icon className="h-5 w-5 shrink-0" />
                {sidebarOpen && <span className="font-medium">{item.label}</span>}
              </Button>
            ))}
          </div>
        </ScrollArea>

        <div className="p-6 border-t border-slate-800 flex items-center gap-3 overflow-hidden">
          <div className="w-10 h-10 rounded-full bg-slate-700 shrink-0 flex items-center justify-center">
            <User className="h-5 w-5 text-slate-400" />
          </div>
          {sidebarOpen && (
            <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }}>
              <div className="text-sm font-semibold whitespace-nowrap">Admin BUMDes</div>
              <div className="text-[10px] text-slate-500 uppercase tracking-widest">v8.0.30 - Stable</div>
            </motion.div>
          )}
        </div>
      </motion.aside>

      {/* Main Content */}
      <main className="flex-1 flex flex-col h-screen overflow-hidden">
        {/* Header */}
        <header className="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between shrink-0 shadow-sm z-10">
          <div className="flex items-center gap-4">
            <Button variant="ghost" size="icon" onClick={() => setSidebarOpen(!sidebarOpen)} className="text-slate-400">
              <Menu className="h-5 w-5" />
            </Button>
            <div className="text-slate-500 text-sm hidden md:block">
              {new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })} | {new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })} WIB
            </div>
          </div>
          <div className="flex items-center gap-4">
            <div className="relative hidden lg:block">
              <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
              <input 
                type="text" 
                placeholder="Cari data..." 
                className="pl-10 pr-4 h-9 w-64 bg-slate-100 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
              />
            </div>
            <Button variant="ghost" size="icon" className="relative text-slate-400 hover:text-indigo-600">
              <Bell className="h-5 w-5" />
              <span className="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
            </Button>
            <div className="h-8 w-[1px] bg-slate-200"></div>
            <Button className="bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200 h-9 px-4 rounded-lg text-sm font-medium transition-all active:scale-95">
              + Transaksi Baru
            </Button>
          </div>
        </header>

        {/* Viewport */}
        <ScrollArea className="flex-1 p-6">
          <div className="max-w-7xl mx-auto w-full">
            <AnimatePresence mode="wait">
              <motion.div
                key={activeModule}
                initial={{ opacity: 0, y: 10 }}
                animate={{ opacity: 1, y: 0 }}
                exit={{ opacity: 0, y: -10 }}
                transition={{ duration: 0.2 }}
              >
                {activeModule === 'dashboard' && <Dashboard />}
                {activeModule === 'armada' && <ArmadaModule />}
                {activeModule === 'gudang' && <WarehouseModule />}
                {activeModule === 'brilink' && <BRILinkModule />}
              </motion.div>
            </AnimatePresence>
          </div>
        </ScrollArea>
      </main>
      <Toaster />
    </div>
  );
}
