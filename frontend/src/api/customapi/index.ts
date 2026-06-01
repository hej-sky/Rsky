import request from '@/utils/request'

export interface CustomApiParams {
  [key: string]: string | number | undefined
}

export interface CustomApiResponse {
  list: Record<string, any>[]
  total: number
  truncated?: boolean
  max_rows?: number
}

export function getCustomApiData(ruleKey: string, params?: CustomApiParams): Promise<{ code: number; data: CustomApiResponse; message: string }> {
  return request({
    url: `/custom-api/${ruleKey}`,
    method: 'get',
    params
  })
}
