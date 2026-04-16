import { useEffect, useMemo, useState } from 'react';
import { Navigate, Route, Routes, useLocation, useNavigate } from 'react-router-dom';
import type { SessionState } from './state/session';
import { sessionStore } from './state/session';
import { authStorage } from './services/auth';
import { parseApiError } from './services/http';

type PageKey =
  | 'overview'
  | 'contacts'
  | 'groups'
  | 'sender-ids'
  | 'campaigns'
  | 'wallet'
  | 'admin-businesses'
  | 'admin-approvals'
  | 'admin-monitoring';

type NavItem = {
  key: PageKey;
  label: string;
  path: string;
  role: 'all' | 'business' | 'admin';
};

const businessNav: NavItem[] = [
  { key: 'overview', label: 'Overview', path: '/dashboard', role: 'all' },
  { key: 'contacts', label: 'Contacts', path: '/dashboard/contacts', role: 'business' },
  { key: 'groups', label: 'Groups', path: '/dashboard/groups', role: 'business' },
  { key: 'sender-ids', label: 'Sender IDs', path: '/dashboard/sender-ids', role: 'business' },
  { key: 'campaigns', label: 'Campaigns', path: '/dashboard/campaigns', role: 'business' },
  { key: 'wallet', label: 'Wallet', path: '/dashboard/wallet', role: 'business' },
];

const adminNav: NavItem[] = [
  { key: 'admin-businesses', label: 'Businesses', path: '/dashboard/admin/businesses', role: 'admin' },
  { key: 'admin-approvals', label: 'Approvals', path: '/dashboard/admin/approvals', role: 'admin' },
  { key: 'admin-monitoring', label: 'Monitoring', path: '/dashboard/admin/monitoring', role: 'admin' },
];

const formatMoney = (value: number) => new Intl.NumberFormat('en-KE', { style: 'currency', currency: 'KES' }).format(value);

function useSession() {
  const [session, setSession] = useState(sessionStore.getState() as SessionState);

  useEffect(() => sessionStore.subscribe(setSession), []);

  return session;
}

function App() {
  useEffect(() => {
    if (authStorage.getToken()) {
      sessionStore.bootstrap();
    }
  }, []);

  return (
    <Routes>
      <Route path="/" element={<Navigate to="/dashboard" replace />} />
      <Route path="/login" element={<AuthShell mode="login" />} />
      <Route path="/register" element={<AuthShell mode="register" />} />
      <Route
        path="/dashboard/*"
        element={
          <ProtectedRoute>
            <DashboardLayout />
          </ProtectedRoute>
        }
      />
      <Route path="*" element={<Navigate to="/dashboard" replace />} />
    </Routes>
  );
}

function ProtectedRoute({ children }: { children: any }) {
  const session = useSession();

  if (session.loading && !session.user) {
    return <FullPageMessage title="Loading session..." description="Preparing your workspace." />;
  }

  if (!session.user) {
    return <Navigate to="/login" replace />;
  }

  return <>{children}</>;
}

function AuthShell({ mode }: { mode: 'login' | 'register' }) {
  const navigate = useNavigate();
  const session = useSession();
  const [form, setForm] = useState({
    name: '',
    email: '',
    password: '',
    business_name: '',
  });
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    if (session.user) {
      navigate('/dashboard', { replace: true });
    }
  }, [navigate, session.user]);

  const submitLabel = mode === 'login' ? 'Sign in' : 'Create account';

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    setError(null);

    try {
      if (mode === 'login') {
        await sessionStore.login({ email: form.email, password: form.password });
      } else {
        await sessionStore.register({
          name: form.name,
          email: form.email,
          password: form.password,
          business_name: form.business_name,
        });
      }

      navigate('/dashboard', { replace: true });
    } catch (err) {
      setError(parseApiError(err).message);
    }
  };

  return (
    <div className="auth-shell">
      <div className="auth-card">
        <div className="brand-mark">Chamac SMS</div>
        <h1>{mode === 'login' ? 'Sign in to your dashboard' : 'Create your Chamac SMS account'}</h1>
        <p>Manage campaigns, contacts, sender IDs, wallet funding, and admin approvals from one place.</p>

        <form className="auth-form" onSubmit={handleSubmit}>
          {mode === 'register' && (
            <>
              <Field label="Full name">
                <input value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} />
              </Field>
              <Field label="Business name">
                <input value={form.business_name} onChange={(e) => setForm({ ...form, business_name: e.target.value })} />
              </Field>
            </>
          )}
          <Field label="Email">
            <input type="email" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
          </Field>
          <Field label="Password">
            <input type="password" value={form.password} onChange={(e) => setForm({ ...form, password: e.target.value })} />
          </Field>

          {error && <div className="alert">{error}</div>}

          <button className="primary-button" type="submit" disabled={session.loading}>
            {session.loading ? 'Please wait...' : submitLabel}
          </button>
        </form>

        <div className="auth-switch">
          {mode === 'login' ? (
            <span>
              No account? <a href="/register">Register</a>
            </span>
          ) : (
            <span>
              Already have an account? <a href="/login">Login</a>
            </span>
          )}
        </div>
      </div>
    </div>
  );
}

function DashboardLayout() {
  const session = useSession();
  const location = useLocation();
  const navigate = useNavigate();
  const role = session.user?.role || 'business';

  const navItems = useMemo(
    () => [...businessNav, ...(role === 'admin' ? adminNav : [])].filter((item: NavItem) => item.role === 'all' || item.role === role),
    [role],
  );

  const title = useMemo(() => {
    if (location.pathname.includes('/admin/businesses')) return 'Businesses';
    if (location.pathname.includes('/admin/approvals')) return 'Approvals';
    if (location.pathname.includes('/admin/monitoring')) return 'Monitoring';
    if (location.pathname.includes('/contacts')) return 'Contacts';
    if (location.pathname.includes('/groups')) return 'Contact Groups';
    if (location.pathname.includes('/sender-ids')) return 'Sender IDs';
    if (location.pathname.includes('/campaigns')) return 'Campaigns';
    if (location.pathname.includes('/wallet')) return 'Wallet & Transactions';
    return 'Dashboard Overview';
  }, [location.pathname]);

  const logout = async () => {
    await sessionStore.logout();
    navigate('/login', { replace: true });
  };

  return (
    <div className="app-shell">
      <aside className="sidebar">
        <div className="brand-mark">Chamac SMS</div>
        <nav className="side-nav">
          {navItems.map((item: NavItem) => (
            <a key={item.key} href={item.path} className={location.pathname === item.path ? 'side-link active' : 'side-link'}>
              {item.label}
            </a>
          ))}
        </nav>
      </aside>

      <div className="workspace">
        <header className="topbar">
          <div>
            <p className="eyebrow">{session.user?.role?.toUpperCase()} USER</p>
            <h1>{title}</h1>
          </div>
          <div className="topbar-actions">
            <span className="pill">{session.user?.businessName || session.user?.email}</span>
            <button className="ghost-button" onClick={logout}>
              Logout
            </button>
          </div>
        </header>

        <main className="content-grid">
          <Routes>
            <Route path="/" element={<OverviewPage role={role} />} />
            <Route path="/contacts" element={<ModulePage title="Contacts" description="Import CSV files, manage contact lists, and segment recipients." />} />
            <Route path="/groups" element={<ModulePage title="Contact Groups" description="Organize contacts into reusable campaign segments." />} />
            <Route path="/sender-ids" element={<ModulePage title="Sender IDs" description="Track sender ID requests and approval status." />} />
            <Route path="/campaigns" element={<ModulePage title="Campaigns" description="Launch SMS campaigns and inspect delivery performance." />} />
            <Route path="/wallet" element={<WalletPage />} />
            <Route path="/admin/businesses" element={<ModulePage title="Businesses" description="Review all registered business tenants and status." />} />
            <Route path="/admin/approvals" element={<ModulePage title="Approvals" description="Approve wallet top-ups and sender ID submissions." />} />
            <Route path="/admin/monitoring" element={<ModulePage title="Monitoring" description="Track system activity, delivery logs, and usage trends." />} />
          </Routes>
        </main>
      </div>
    </div>
  );
}

function OverviewPage({ role }: { role: 'admin' | 'business' }) {
  return (
    <>
      <section className="stats-grid">
        <StatCard label="Campaigns" value="18" note="4 active this week" />
        <StatCard label="Contacts" value="12,540" note="1,240 imported from CSV" />
        <StatCard label="Balance" value={formatMoney(42000)} note="Ready to send" />
        <StatCard label="Delivery rate" value="96.2%" note="Last 30 days" />
      </section>
      <section className="two-column">
        <Panel title="Recent campaigns">
          <ListItem title="Promo Blast" meta="12,000 sent · 11,532 delivered" />
          <ListItem title="Welcome Series" meta="Automated onboarding · 2,440 sent" />
          <ListItem title="Payment Reminder" meta="Business segment · 680 sent" />
        </Panel>
        <Panel title={role === 'admin' ? 'Pending approvals' : 'Wallet activity'}>
          {role === 'admin' ? (
            <>
              <ListItem title="Bluewave Ltd" meta="Sender ID approval pending" />
              <ListItem title="Acme Stores" meta="Wallet top-up awaiting review" />
            </>
          ) : (
            <>
              <ListItem title="Wallet top-up" meta={`${formatMoney(15000)} · Approved`} />
              <ListItem title="Campaign charge" meta={`${formatMoney(2400)} · Deducted`} />
            </>
          )}
        </Panel>
      </section>
    </>
  );
}

function WalletPage() {
  return (
    <section className="two-column">
      <Panel title="Wallet summary">
        <StatCard label="Available balance" value={formatMoney(42000)} note="Enough for 4,500 SMS" />
        <div className="form-grid">
          <Field label="Amount">
            <input placeholder="10000" />
          </Field>
          <Field label="Payment reference">
            <input placeholder="MPESA/REF/12345" />
          </Field>
          <Field label="Reason">
            <input placeholder="Wallet top-up" />
          </Field>
        </div>
        <button className="primary-button">Request payment</button>
      </Panel>
      <Panel title="Recent transactions">
        <ListItem title="Top-up received" meta={`${formatMoney(25000)} · Approved`} />
        <ListItem title="Campaign charge" meta={`${formatMoney(3500)} · SMS dispatch`} />
        <ListItem title="Top-up request" meta={`${formatMoney(10000)} · Pending approval`} />
      </Panel>
    </section>
  );
}

function ModulePage({ title, description }: { title: string; description: string }) {
  return (
    <Panel title={title}>
      <p>{description}</p>
      <div className="placeholder-card">API integration will render lists, filters, and forms here.</div>
    </Panel>
  );
}

function FullPageMessage({ title, description }: { title: string; description: string }) {
  return (
    <div className="auth-shell">
      <div className="auth-card">
        <h1>{title}</h1>
        <p>{description}</p>
      </div>
    </div>
  );
}

function Panel({ title, children }: { title: string; children: any }) {
  return (
    <section className="panel">
      <div className="panel-header">
        <h2>{title}</h2>
      </div>
      {children}
    </section>
  );
}

function StatCard({ label, value, note }: { label: string; value: string; note: string }) {
  return (
    <article className="stat-card">
      <span>{label}</span>
      <strong>{value}</strong>
      <small>{note}</small>
    </article>
  );
}

function ListItem({ title, meta }: { title: string; meta: string }) {
  return (
    <div className="list-item">
      <strong>{title}</strong>
      <span>{meta}</span>
    </div>
  );
}

function Field({ label, children }: { label: string; children: any }) {
  return (
    <label className="field">
      <span>{label}</span>
      {children}
    </label>
  );
}

export default App;