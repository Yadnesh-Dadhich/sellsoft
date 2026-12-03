import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async manufacturerList(context, payload) {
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
                    console.log('Error in get manufacturers api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async manufacturerDelete(context, payload) {
        try {
            return await axios.delete(
                context.rootGetters.getAppApiUrl + '/manufacturer/' + parseInt(payload.id),
                {
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in delete manufacturer api call', e);
            });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getManufacturer(context, payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/manufacturer/' + parseInt(payload),
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in get manufacturer api call', e);
            })
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getManufacturersList(context) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/manufacturer'+'?dropdown=true',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get manufacturers api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    }
}