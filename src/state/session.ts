import { authApi, authStorage, type AuthUser, type LoginPayload, type RegisterPayload } from '../services/auth';

export type SessionState = {
  user: AuthUser | null;
  token: string | null;
  loading: boolean;
};

type SessionListener = (state: SessionState) => void;

const listeners = new Set<SessionListener>();

const state: SessionState = {
  user: authStorage.getUser(),
  token: authStorage.getToken(),
  loading: false,
};

const notify = () => {
  listeners.forEach((listener) => listener({ ...state }));
};

export const sessionStore = {
  getState: () => ({ ...state }),
  subscribe: (listener: SessionListener) => {
    listeners.add(listener);
    listener({ ...state });
    return () => listeners.delete(listener);
  },
  setLoading: (loading: boolean) => {
    state.loading = loading;
    notify();
  },
  setSession: (user: AuthUser, token: string) => {
    state.user = user;
    state.token = token;
    authStorage.setUser(user);
    authStorage.setToken(token);
    notify();
  },
  clearSession: () => {
    state.user = null;
    state.token = null;
    authStorage.clear();
    notify();
  },
  async login(payload: LoginPayload) {
    state.loading = true;
    notify();
    try {
      const response = await authApi.login(payload);
      sessionStore.setSession(response.user, response.token);
      return response.user;
    } finally {
      state.loading = false;
      notify();
    }
  },
  async register(payload: RegisterPayload) {
    state.loading = true;
    notify();
    try {
      const response = await authApi.register(payload);
      sessionStore.setSession(response.user, response.token);
      return response.user;
    } finally {
      state.loading = false;
      notify();
    }
  },
  async logout() {
    try {
      await authApi.logout();
    } finally {
      sessionStore.clearSession();
    }
  },
  async bootstrap() {
    if (!state.token) {
      return null;
    }

    state.loading = true;
    notify();

    try {
      const user = await authApi.me();
      state.user = user;
      authStorage.setUser(user);
      notify();
      return user;
    } catch {
      sessionStore.clearSession();
      return null;
    } finally {
      state.loading = false;
      notify();
    }
  },
};