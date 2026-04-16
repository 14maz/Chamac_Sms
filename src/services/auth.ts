import { http, parseApiError } from './http';
import { endpoints } from './endpoints';

export type UserRole = 'admin' | 'business';

export type AuthUser = {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  businessName?: string;
};

export type LoginPayload = {
  email: string;
  password: string;
};

export type RegisterPayload = {
  name: string;
  email: string;
  password: string;
  business_name: string;
};

export type AuthResponse = {
  token: string;
  user: AuthUser;
};

const tokenKey = 'chamac_sms_token';
const userKey = 'chamac_sms_user';

export const authStorage = {
  getToken: () => localStorage.getItem(tokenKey),
  setToken: (token: string) => localStorage.setItem(tokenKey, token),
  removeToken: () => localStorage.removeItem(tokenKey),
  getUser: () => {
    const raw = localStorage.getItem(userKey);
    return raw ? (JSON.parse(raw) as AuthUser) : null;
  },
  setUser: (user: AuthUser) => localStorage.setItem(userKey, JSON.stringify(user)),
  removeUser: () => localStorage.removeItem(userKey),
  clear: () => {
    authStorage.removeToken();
    authStorage.removeUser();
  },
};

export const authApi = {
  async login(payload: LoginPayload): Promise<AuthResponse> {
    try {
      const { data } = await http.post(endpoints.auth.login, payload);
      return data as AuthResponse;
    } catch (error) {
      throw parseApiError(error);
    }
  },
  async register(payload: RegisterPayload): Promise<AuthResponse> {
    try {
      const { data } = await http.post(endpoints.auth.registerBusiness, payload);
      return data as AuthResponse;
    } catch (error) {
      throw parseApiError(error);
    }
  },
  async logout(): Promise<void> {
    try {
      await http.post(endpoints.auth.logout);
    } catch (error) {
      throw parseApiError(error);
    }
  },
  async me(): Promise<AuthUser> {
    try {
      const { data } = await http.get(endpoints.auth.me);
      return data as AuthUser;
    } catch (error) {
      throw parseApiError(error);
    }
  },
};