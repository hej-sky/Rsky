import 'axios'

declare module 'axios' {
  export interface AxiosResponse<T = any, D = any> {
    data: T
    status: number
    statusText: string
    headers: any
    config: AxiosRequestConfig<D>
    request?: any
    code?: number
    message?: string
    type?: string
  }
}
