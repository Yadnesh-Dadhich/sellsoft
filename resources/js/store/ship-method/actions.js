import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async getshipMethodList(context,payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/shipping-methods/list' + '?carrier=' + payload,
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get ship methods api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    }
}