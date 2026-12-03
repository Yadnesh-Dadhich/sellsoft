import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async getCarriersList(context) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/carriers' + '?dropdown=true',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get Carriers api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    }
}