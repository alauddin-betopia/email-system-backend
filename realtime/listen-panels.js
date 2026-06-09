import 'dotenv/config'
import { createClient } from '@supabase/supabase-js'

console.log('ENV CHECK:', {
  url: process.env.SUPABASE_URL,
  anon: process.env.SUPABASE_ANON_KEY ? 'SET' : 'MISSING',
})

const supabase = createClient(
  process.env.SUPABASE_URL,
  process.env.SUPABASE_ANON_KEY
)

console.log('🔌 Connecting to Supabase Realtime...')

supabase
  .channel('panels-changes')
  .on(
    'postgres_changes',
    {
      event: '*',
      schema: 'public',
      table: 'panels',
    },
    payload => {
      console.log('🔥 Realtime event:', JSON.stringify(payload, null, 2))
    }
  )
  .subscribe(status => {
    console.log('📡 Subscription status:', status)
  })
