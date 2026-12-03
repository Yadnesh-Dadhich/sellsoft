import axios from 'axios';
import { useCookies } from "vue3-cookies";
const { cookies } = useCookies();

export default {
    async vendorsList(context, payload) {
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
                    console.log('Error in get vendors api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async vendorDelete(context, payload) {
        try {
            return await axios.delete(
                context.rootGetters.getAppApiUrl + '/vendor/' + parseInt(payload.id),
                {
                    headers: {
                        'Authorization': 'Bearer ' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in delete vendor api call', e);
            });
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getVendor(context, payload) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/vendor/' + parseInt(payload),
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }
            ).then((res) => {
                return res;
            }).catch(e => {
                console.log('Error in get vendor api call', e);
            })
        } catch (error) {
            console.log('Error', error);
        }
    },
    async getVendorsList(context) {
        try {
            return await axios.get(
                context.rootGetters.getAppApiUrl + '/vendor'+'?dropdown=true',
                {
                    headers: {
                        'Authorization': 'Bearer' + cookies.get('access_token')
                    }
                }).then((res) => {
                    return res;
                }).catch(e => {
                    console.log('Error in get vendors api call', e);
                });
        } catch (error) {
            console.log('Error', error);
        }
    }
}