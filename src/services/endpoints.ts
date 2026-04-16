export const endpoints = {
  auth: {
    registerBusiness: '/auth/register-business',
    login: '/auth/login',
    logout: '/auth/logout',
    me: '/auth/me',
  },
  businesses: {
    list: '/businesses',
    detail: (id: string | number) => `/businesses/${id}`,
    approvals: '/admin/business-approvals',
    approve: (id: string | number) => `/admin/business-approvals/${id}/approve`,
    reject: (id: string | number) => `/admin/business-approvals/${id}/reject`,
  },
  campaigns: {
    list: '/campaigns',
    detail: (id: string | number) => `/campaigns/${id}`,
    create: '/campaigns',
    recipients: (id: string | number) => `/campaigns/${id}/recipients`,
  },
  wallets: {
    detail: '/wallet',
    transactions: '/wallet/transactions',
    fund: '/wallet/fund',
  },
  deliveryLogs: {
    list: '/delivery-logs',
    detail: (id: string | number) => `/delivery-logs/${id}`,
  },
  senderIds: {
    list: '/sender-ids',
    approvals: '/admin/sender-id-approvals',
    approve: (id: string | number) => `/admin/sender-id-approvals/${id}/approve`,
    reject: (id: string | number) => `/admin/sender-id-approvals/${id}/reject`,
  },
  dashboard: {
    overview: '/dashboard/overview',
  },
} as const;