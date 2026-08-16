export interface ApiUser {
  id: number;
  name: string;
  email: string;
}

export interface CoaCategory {
  id: number;
  name: string;
  type: "income" | "expense";
  accounts_count?: number;
}

export interface ChartOfAccount {
  id: number;
  code: string;
  name: string;
  coa_category_id: number;
  category?: CoaCategory;
  transactions_count?: number;
}

export interface Transaction {
  id: number;
  transaction_date: string;
  coa_id: number;
  coa?: ChartOfAccount;
  description: string | null;
  debit: number;
  credit: number;
}

export interface Paginated<T> {
  message: string;
  data: T[];
  meta: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
  };
}

export interface Single<T> {
  message: string;
  data: T;
}

/** Peta bulan "YYYY-MM" ke nominal. */
export type AmountsByPeriod = Record<string, number>;

export interface ProfitLossRow {
  category_id: number;
  category: string;
  amounts: AmountsByPeriod;
  total: number;
}

export interface ProfitLossTotal {
  amounts: AmountsByPeriod;
  total: number;
}

export interface ProfitLossSection {
  rows: ProfitLossRow[];
  total: ProfitLossTotal;
}

export interface ProfitLossReport {
  start_month: string;
  end_month: string;
  periods: string[];
  sections: {
    income: ProfitLossSection;
    expense: ProfitLossSection;
  };
  net_income: ProfitLossTotal;
}
