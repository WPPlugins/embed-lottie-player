import { useEffect } from "@wordpress/element";
import LicenseHandler from "./../../license/license";
import scramble from "../../utils/scramble";
import useWPOptionQuery from "./../../hooks/useWPOptionQuery";

import data from "./../../../config.json";
import orgConfig from "./../../../../bsdk_config.json";
const { sdkPrefix } = data;

const BPLSDK = ({ setAttributes }) => {
  const prefix = orgConfig.prefix || sdkPrefix;
  const { data } = useWPOptionQuery(`${prefix}_pipe`);

  useEffect(() => {
    if (!prefix) {
      // eslint-disable-next-line no-console
      console.error("prefix is not found");
    } else if (data) {
      const decode = scramble(data, "decode");
      try {
        const info = JSON.parse(decode);
        if (info.time < new Date().getTime() - 60 * 60 * 24 * 2 * 1000) {
          const handler = new LicenseHandler(prefix, [info?.permalink]);
          handler.verifyLicense(info.key);
        }
        setAttributes({ isPremium: info?.activated || false });
      } catch (error) {
        setAttributes({ isPremium: false });
      }
    }
  }, [data]);

  return <span></span>;
};
export default BPLSDK;
