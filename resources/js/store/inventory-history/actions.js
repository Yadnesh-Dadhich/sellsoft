import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async inventoryHistoryList(context, payload) {
        try {
            return await axios.get(
                payload.url,
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get inventory history api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    },
}